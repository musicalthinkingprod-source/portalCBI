<?php

namespace App\Helpers;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Observación automática de cierre de año (informe de promedios final).
 *
 * Reglas:
 *  - Pierde 3 o más áreas (promedio de área < 7.0)  → no es promovido.
 *  - Pierde alguna asignatura (media < 7.0) o 1–2 áreas → debe habilitar.
 *  - No pierde nada → felicitaciones (grado 11: "aprobó el grado").
 *  - Preescolar no reprueba → siempre promovido.
 *
 * Solo cuentan las asignaturas que ponderan en el grado (peso > 0).
 */
class ObservacionFinal
{
    const NOTA_MINIMA      = 7.0;
    const AREAS_PIERDE_ANO = 3;

    // Estudiantes sin observación automática (resultado distorsionado por notas faltantes del P4).
    const EXCLUIDOS = [24025, 23027];

    /**
     * La observación solo se muestra cuando ya inició la entrega del boletín
     * del último período (B4) del año en curso.
     */
    public static function disponible(): bool
    {
        $inicio = DB::table('FECHAS')->where('CODIGO_FECHA', 'B4')->value('INICIO');
        if (!$inicio) return false;

        $inicio = Carbon::parse($inicio);
        return $inicio->year === now()->year && $inicio->lte(now());
    }

    /**
     * @param array       $areasCalc [areaId => ['nombre', 'materias' => [matId => ['data' => [...], 'media']], 'promedio']]
     * @return array{tipo: string, texto: string, areas: string[], materias: string[]}|null
     */
    public static function calcular(array $areasCalc, string $nivel, ?string $curso, ?int $codigo = null): ?array
    {
        if ($codigo !== null && in_array($codigo, self::EXCLUIDOS, true)) {
            return null;
        }

        $esOnce = (int) preg_replace('/\D/', '', $curso ?? '') === 11;
        $felicitacion = $esOnce
            ? 'Felicitaciones, aprobó el grado.'
            : 'Felicitaciones, ha sido promovido al siguiente grado.';

        if ($nivel === 'PE') {
            return ['tipo' => 'promovido', 'texto' => $felicitacion, 'areas' => [], 'materias' => []];
        }

        $areasPerdidas    = [];
        $materiasPerdidas = [];
        foreach ($areasCalc as $area) {
            if ($area['promedio'] !== null && $area['promedio'] < self::NOTA_MINIMA) {
                $areasPerdidas[] = $area['nombre'];
            }
            foreach ($area['materias'] as $matId => $mat) {
                if (PonderacionArea::peso((int) $matId, $nivel) <= 0) continue;
                if ($mat['media'] !== null && $mat['media'] < self::NOTA_MINIMA) {
                    $materiasPerdidas[] = $mat['data']['nombre'];
                }
            }
        }

        if (count($areasPerdidas) >= self::AREAS_PIERDE_ANO) {
            return [
                'tipo'     => 'reprobado',
                'texto'    => 'No es promovido al siguiente grado.',
                'areas'    => $areasPerdidas,
                'materias' => $materiasPerdidas,
            ];
        }

        if (!empty($materiasPerdidas) || !empty($areasPerdidas)) {
            return [
                'tipo'     => 'habilita',
                'texto'    => 'Debe habilitar: ' . implode(', ', $materiasPerdidas ?: $areasPerdidas) . '.',
                'areas'    => $areasPerdidas,
                'materias' => $materiasPerdidas,
            ];
        }

        return ['tipo' => 'promovido', 'texto' => $felicitacion, 'areas' => [], 'materias' => []];
    }
}
