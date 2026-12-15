<?php

namespace App\Support;

use App\Models\MatInscripcion;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Habilitaciones de fin de año → compromisos de la orden de matrícula.
 *
 *  - Habilitó (H)     → sin compromiso
 *  - No habilitó (N)  → «PROMOVIDO CON COMPROMISO ACADÉMICO EN: MATEMÁTICAS»
 *  Quien habilitó todo queda sin compromiso (no se le sugiere nada por notas).
 *  Cualquier otro valor en la columna ESTADO (notas, F, P, vacío) se ignora.
 *
 * Si el estudiante no está en el reporte, se usa la sugerencia por notas de
 * siempre (OrdenesAntiguos::compromisoAcademico).
 */
class Habilitaciones
{
    const PREFIJO_HABILITO   = 'HABILITÓ: ';
    const PREFIJO_COMPROMISO = 'PROMOVIDO CON COMPROMISO ACADÉMICO EN: ';

    /**
     * Textos que genera el sistema (se reemplazan al recalcular; los manuales se conservan).
     * «HABILITÓ:» ya no se genera, pero se reconoce para quitarlo de donde quedó.
     */
    const PREFIJOS_AUTOMATICOS = [self::PREFIJO_HABILITO, self::PREFIJO_COMPROMISO, 'COMPROMISO ACADÉMICO EN:'];

    /** Escritura uniforme de materias que en el reporte vienen de dos formas. */
    const MATERIAS = ['Algebra' => 'Álgebra', 'Catedra de Paz' => 'Cátedra de Paz'];

    /** Lee el Excel: [[curso, CODIGO, nombre, materia, estado, nota], …] y las filas que no se entendieron. */
    public static function leerExcel(string $archivo): array
    {
        $filas = \PhpOffice\PhpSpreadsheet\IOFactory::load($archivo)->getActiveSheet()->toArray(null, true, true, false);
        $out = $raras = [];
        foreach ($filas as $i => $r) {
            if (!is_numeric($r[2] ?? null)) {
                continue;   // títulos, leyenda y encabezados
            }
            $materia = trim((string) $r[4]);
            $materia = self::MATERIAS[$materia] ?? $materia;
            $estado  = strtoupper(trim((string) $r[5]));
            // Solo cuentan H (habilitó) y N (no habilitó); lo demás se informa y no genera compromiso
            if (!in_array($estado, ['H', 'N'], true) || $materia === '') {
                $raras[] = "{$r[2]} {$materia}: «{$r[5]}»";
                continue;
            }
            $out[] = ['curso' => trim((string) $r[1]), 'CODIGO' => (int) $r[2], 'nombre' => trim((string) $r[3]),
                      'materia' => $materia, 'estado' => $estado, 'nota' => null];
        }

        return [$out, $raras];
    }

    /** Reemplaza las habilitaciones del año $anio con las del reporte. */
    public static function guardar(int $anio, array $filas, ?string $usuario): int
    {
        DB::transaction(function () use ($anio, $filas, $usuario) {
            DB::table('mat_habilitaciones')->where('anio', $anio)->delete();
            foreach (array_chunk($filas, 200) as $lote) {
                DB::table('mat_habilitaciones')->insert(array_map(fn ($f) => [
                    'anio' => $anio, 'CODIGO' => $f['CODIGO'], 'curso' => $f['curso'] ?: null, 'materia' => $f['materia'],
                    'estado' => $f['estado'], 'nota' => $f['nota'], 'cargado_por' => $usuario,
                    'created_at' => now(), 'updated_at' => now(),
                ], $lote));
            }
        });

        return count($filas);
    }

    /**
     * Compromisos por habilitación del estudiante, o null si no está en el reporte
     * de $anio (por defecto el año académico activo).
     */
    public static function compromisos(int $codigo, ?int $anio = null): ?array
    {
        if (!Schema::hasTable('mat_habilitaciones')) {
            return null;
        }
        $filas = DB::table('mat_habilitaciones')->where('anio', $anio ?? AnioAcademico::actual())
            ->where('CODIGO', $codigo)->orderBy('id')->get();

        return $filas->isEmpty() ? null : self::armar($filas);
    }

    /** Compromisos a partir de filas con materia y estado (de la tabla o del Excel). */
    public static function armar(iterable $filas): array
    {
        $filas = collect($filas)->map(fn ($f) => (object) $f);
        $lista = fn ($estados) => mb_strtoupper(implode(', ', $filas->whereIn('estado', $estados)->pluck('materia')->unique()->all()));
        $out = [];
        if ($n = $lista(['N'])) {
            $out[] = ['texto' => self::PREFIJO_COMPROMISO . $n, 'tiempo' => ''];
        }

        return $out;
    }

    /** Lo que se sugiere al crear la orden: habilitaciones si las hay; si no, por notas. */
    public static function sugeridos(int $codigo): array
    {
        $hab = self::compromisos($codigo);
        if ($hab !== null) {
            return $hab;
        }
        $notas = OrdenesAntiguos::compromisoAcademico(OrdenesAntiguos::resultadoAcademico($codigo));

        return $notas ? [$notas] : [];
    }

    public static function esAutomatico(?string $texto): bool
    {
        $t = mb_strtoupper(trim((string) $texto));
        foreach (self::PREFIJOS_AUTOMATICOS as $p) {
            if (str_starts_with($t, $p)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Compromisos de la inscripción con los de habilitación: quita los automáticos
     * anteriores (por notas o habilitación) y conserva los escritos a mano.
     * Devuelve la lista nueva, o null si el estudiante no está en el reporte.
     */
    public static function aplicados(MatInscripcion $ins, ?int $anio = null, ?array $hab = null): ?array
    {
        $hab ??= self::compromisos((int) $ins->CODIGO, $anio);
        if ($hab === null) {
            return null;
        }
        $manuales = array_values(array_filter($ins->compromisos ?? [], fn ($c) => !self::esAutomatico($c['texto'] ?? '')));

        return array_merge($hab, $manuales);
    }
}
