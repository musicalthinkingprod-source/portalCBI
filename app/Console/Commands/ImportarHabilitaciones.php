<?php

namespace App\Console\Commands;

use App\Models\MatInscripcion;
use App\Support\AnioAcademico;
use App\Support\Habilitaciones;
use App\Support\Inscripciones;
use Illuminate\Console\Command;

/**
 * Carga el Reporte de Habilitaciones (Excel) y pone los compromisos en las
 * matrículas del año siguiente. Las órdenes que se creen después también los
 * toman (OrdenesAntiguos::crearInscripcion → Habilitaciones::sugeridos).
 *
 *   php artisan matriculas:habilitaciones "C:\...\Reporte Habilitaciones.xlsx"            (simula)
 *   php artisan matriculas:habilitaciones "C:\...\Reporte Habilitaciones.xlsx" --ejecutar
 */
class ImportarHabilitaciones extends Command
{
    protected $signature = 'matriculas:habilitaciones {archivo} {--anio= : Año lectivo de las habilitaciones (por defecto el activo)} {--ejecutar : Guardar; sin esto solo muestra}';

    protected $description = 'Importa el reporte de habilitaciones y actualiza los compromisos de las matrículas';

    /** Ya firmadas o retiradas: no se tocan, se informan. */
    const NO_TOCAR = ['matriculado', 'desistio', 'no_admitido'];

    public function handle(): int
    {
        $anio = (int) ($this->option('anio') ?: AnioAcademico::actual());
        $ejecutar = (bool) $this->option('ejecutar');

        [$filas, $raras] = Habilitaciones::leerExcel($this->argument('archivo'));
        $estados = array_count_values(array_column($filas, 'estado'));
        $this->info("Reporte {$anio}: " . count($filas) . ' filas, ' . count(array_unique(array_column($filas, 'CODIGO'))) . ' estudiantes · '
            . collect($estados)->map(fn ($n, $e) => "$e=$n")->implode(' '));
        foreach ($raras as $r) {
            $this->warn('  · Ignorada (no es H ni N): ' . $r);
        }

        if ($ejecutar) {
            Habilitaciones::guardar($anio, $filas, 'CONSOLA');
            $this->info('Habilitaciones guardadas en mat_habilitaciones.');
        }

        // Compromisos en las matrículas del año siguiente
        $porCodigo = collect($filas)->groupBy('CODIGO');
        $inscripciones = MatInscripcion::where('anio', Inscripciones::anioActual())->whereIn('CODIGO', $porCodigo->keys())->get()->keyBy('CODIGO');
        $cambian = $sinCambio = $omitidas = [];
        foreach ($inscripciones as $codigo => $ins) {
            $nuevo = Habilitaciones::aplicados($ins, $anio, Habilitaciones::armar($porCodigo[$codigo]));
            if ($nuevo === null || $nuevo == ($ins->compromisos ?? [])) {
                $sinCambio[] = $codigo;
                continue;
            }
            if (in_array($ins->estado, self::NO_TOCAR, true)) {
                $omitidas[] = "{$codigo} ({$ins->estado}): " . implode(' · ', array_column($nuevo, 'texto'));
                continue;
            }
            $aviso = $ins->orden_enviada_at ? ' [orden ya enviada]' : '';
            $aviso .= $ins->estado === 'lista_firma' ? ' [lista para firma: reimprimir contrato]' : '';
            $cambian[] = "{$codigo} {$ins->estado}{$aviso}\n      antes: " . (implode(' · ', array_column($ins->compromisos ?? [], 'texto')) ?: '—')
                . "\n      ahora: " . implode(' · ', array_column($nuevo, 'texto'));
            if ($ejecutar) {
                $ins->compromisos = $nuevo;
                $ins->save();
                $ins->registrar('condicionamientos', 'Compromisos según el reporte de habilitaciones ' . $anio . ': '
                    . implode(' · ', array_column($nuevo, 'texto')) . '.', null, 'SISTEMA');
            }
        }

        $this->newLine();
        $this->info(($ejecutar ? 'Actualizadas' : 'Se actualizarían') . ': ' . count($cambian));
        foreach ($cambian as $c) {
            $this->line('  ' . $c);
        }
        if ($omitidas) {
            $this->warn('No se tocan (ya firmadas o retiradas), revisar a mano: ' . count($omitidas));
            foreach ($omitidas as $o) {
                $this->line('  ' . $o);
            }
        }
        $this->line('Ya estaban al día: ' . count($sinCambio));
        $sinIns = $porCodigo->keys()->diff($inscripciones->keys());
        $this->line('Sin matrícula ' . Inscripciones::anioActual() . ' todavía (tomarán el compromiso al crear su orden): ' . $sinIns->count()
            . ($sinIns->isNotEmpty() ? ' → ' . $sinIns->implode(', ') : ''));

        if (!$ejecutar) {
            $this->comment('Nada cambió. Para guardar: agregue --ejecutar');
        }

        return self::SUCCESS;
    }
}
