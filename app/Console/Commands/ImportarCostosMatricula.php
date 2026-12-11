<?php

namespace App\Console\Commands;

use App\Models\MatCosto;
use App\Models\MatInscripcion;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;

/**
 * Importa los costos del contrato de matrícula (matrícula, pensión mensual y
 * bibliobanco por estudiante) desde los Excel de tesorería.
 *
 *  - ANTIGUOS: columna A = CODIGO del estudiante.
 *  - NUEVOS:   se cruzan por la columna «orden de matricula» (código de
 *              orden) confirmando el nombre; si no cuadra, por nombre.
 *
 * Idempotente: vuelve a cargar el mismo archivo actualiza los valores.
 *
 * Uso:
 *   php artisan matriculas:importar-costos --dry
 *   php artisan matriculas:importar-costos
 */
class ImportarCostosMatricula extends Command
{
    protected $signature = 'matriculas:importar-costos
        {--anio=2027}
        {--antiguos= : Ruta al .xlsx de antiguos (por defecto el de Descargas)}
        {--nuevos= : Ruta al .xlsx de nuevos (por defecto el de Descargas)}
        {--dry : Solo muestra el plan, no escribe nada}';

    protected $description = 'Importa los costos de matrícula por estudiante desde los Excel de tesorería.';

    public function handle(): int
    {
        $anio = (int) $this->option('anio');
        $descargas = getenv('USERPROFILE') . DIRECTORY_SEPARATOR . 'Downloads' . DIRECTORY_SEPARATOR;
        $archivos = [
            'antiguo' => $this->option('antiguos') ?: $descargas . "COSTOS AÑO {$anio}-ANTIGUOS.xlsx",
            'nuevo'   => $this->option('nuevos') ?: $descargas . "COSTOS AÑO {$anio} -NUEVOS.xlsx",
        ];

        $filas = [];
        foreach ($archivos as $tipo => $ruta) {
            if (! is_file($ruta)) {
                $this->error("No existe el archivo de {$tipo}s: {$ruta}");
                return self::FAILURE;
            }
            foreach ($this->leer($ruta) as $f) {
                $filas[] = $this->resolver($tipo, $f, $anio) + ['archivo' => basename($ruta)];
            }
        }

        // Dos filas del Excel no pueden caer en el mismo estudiante
        $vistos = [];
        foreach ($filas as &$f) {
            $k = $f['tipo'] === 'nuevo' ? 'i' . $f['inscripcion_id'] : 'c' . $f['CODIGO'];
            if (($f['CODIGO'] || $f['inscripcion_id']) && isset($vistos[$k])) {
                $f['aviso'] = "repetido con la fila de «{$vistos[$k]}» (no se carga)";
                $f['CODIGO'] = $f['inscripcion_id'] = null;
            } else {
                $vistos[$k] = $f['nombre'];
            }
        }
        unset($f);

        $avisos = array_filter($filas, fn ($f) => $f['aviso']);
        foreach ($avisos as $f) {
            $this->warn("  [{$f['tipo']}] {$f['ref']} {$f['nombre']}: {$f['aviso']}");
        }
        $validas = array_filter($filas, fn ($f) => $f['CODIGO'] || $f['inscripcion_id']);
        $this->info(sprintf('%d filas leídas, %d se cargan, %d con aviso.', count($filas), count($validas), count($avisos)));

        if ($this->option('dry')) {
            $this->line('(--dry: no se escribió nada)');
            return self::SUCCESS;
        }

        DB::transaction(function () use ($validas, $anio) {
            foreach ($validas as $f) {
                $clave = $f['tipo'] === 'nuevo'
                    ? ['anio' => $anio, 'inscripcion_id' => $f['inscripcion_id']]
                    : ['anio' => $anio, 'CODIGO' => $f['CODIGO']];
                MatCosto::updateOrCreate($clave, [
                    'tipo'        => $f['tipo'],
                    'CODIGO'      => $f['CODIGO'],
                    'inscripcion_id' => $f['inscripcion_id'],
                    'nombre'      => $f['nombre'],
                    'grado'       => $f['grado'],
                    'matricula'   => $f['matricula'],
                    'pension'     => $f['pension'],
                    'bibliobanco' => $f['bibliobanco'],
                    'archivo'     => $f['archivo'],
                ]);
            }
        });

        $this->info('Costos guardados en mat_costos.');
        return self::SUCCESS;
    }

    /** Filas de la primera hoja: [ref, nombre, grado, matrícula, pensión, bibliobanco, orden]. */
    private function leer(string $ruta): array
    {
        $hoja = IOFactory::load($ruta)->getSheet(0)->toArray(null, true, false, false);
        array_shift($hoja);   // encabezado

        return array_values(array_filter(array_map(fn ($r) => [
            'ref'         => trim((string) ($r[0] ?? '')),
            'nombre'      => trim((string) ($r[1] ?? '')),
            'grado'       => strtoupper(trim((string) ($r[2] ?? ''))),
            'matricula'   => $this->valor($r[3] ?? null),
            'pension'     => $this->valor($r[4] ?? null),
            'bibliobanco' => $this->valor($r[5] ?? null),
            'orden'       => strtoupper(trim((string) ($r[11] ?? ''))),
        ], $hoja), fn ($f) => $f['ref'] !== ''));
    }

    private function valor($v): ?int
    {
        $v = preg_replace('/[^\d]/', '', (string) (is_float($v) ? (int) round($v) : $v));
        return $v === '' ? null : (int) $v;
    }

    /** Ubica a quién pertenece la fila y deja anotado lo que no cuadra. */
    private function resolver(string $tipo, array $f, int $anio): array
    {
        $f += ['tipo' => $tipo, 'CODIGO' => null, 'inscripcion_id' => null, 'aviso' => null];
        $ref = (int) $f['ref'];

        if ($tipo === 'antiguo') {
            if (! DB::table('ESTUDIANTES')->where('CODIGO', $ref)->exists()) {
                $f['aviso'] = 'CODIGO no existe en ESTUDIANTES (no se carga)';
                return $f;
            }
            $f['CODIGO'] = $ref;
            return $f;
        }

        // La columna A del Excel de nuevos no es el número de inscripción: se cruza
        // por código de orden confirmando el nombre y, si no cuadra, solo por nombre.
        $nuevos = MatInscripcion::where('anio', $anio)->where('tipo', 'nuevo')->get();
        $ins = $f['orden'] !== '' ? $nuevos->firstWhere('codigo_orden', $f['orden']) : null;
        if ($ins && ! $this->mismoNombre($f['nombre'], $ins->nombre_completo)) {
            $ins = null;
        }
        if (! $ins) {
            $porNombre = $nuevos->filter(fn ($i) => $this->mismoNombre($f['nombre'], $i->nombre_completo));
            if ($porNombre->count() !== 1) {
                $f['aviso'] = $porNombre->isEmpty()
                    ? 'no se encontró la inscripción (no se carga)'
                    : 'el nombre coincide con varias inscripciones (no se carga)';
                return $f;
            }
            $ins = $porNombre->first();
            $f['aviso'] = "código de orden del Excel «{$f['orden']}» no corresponde; se cruzó por nombre con INS-"
                . str_pad($ins->id, 4, '0', STR_PAD_LEFT) . " «{$ins->nombre_completo}» (orden {$ins->codigo_orden})";
        }
        $f['inscripcion_id'] = $ins->id;
        $f['CODIGO'] = $ins->CODIGO;

        return $f;
    }

    private function mismoNombre(string $a, ?string $b): bool
    {
        $norm = fn ($s) => collect(preg_split('/\s+/', strtoupper(\Illuminate\Support\Str::ascii((string) $s))))->filter()->sort()->values();
        $x = $norm($a);
        $y = $norm($b);
        return $x->intersect($y)->count() >= min(2, $x->count());
    }
}
