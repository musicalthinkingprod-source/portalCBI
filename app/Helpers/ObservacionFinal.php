<?php

namespace App\Helpers;

use App\Support\AnioAcademico;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;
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
 *
 * Si el estudiante está en el reporte de habilitaciones (mat_habilitaciones)
 * del año, el reporte manda sobre las notas:
 *  - Todo H (habilitó)        → «Habilitó …. Es promovido al siguiente grado.»
 *  - Todo N (no habilitó)     → «Es promovido … con compromiso académico en: …»
 *  - H y N a la vez           → compromiso en las N + «Habilitó: …» las H
 *  - Alguna P (pendiente)     → «Debe habilitar: …» con las pendientes
 *
 * Los textos se editan sin tocar código (pantalla «Textos de la observación
 * final», guardados en parametros_sistema con clave obs_final.*).
 */
class ObservacionFinal
{
    const NOTA_MINIMA      = 7.0;
    const AREAS_PIERDE_ANO = 3;

    // Estudiantes sin observación automática (resultado distorsionado por notas faltantes del P4).
    const EXCLUIDOS = [24025, 23027];

    /**
     * Textos por defecto. {materias} se reemplaza por la lista de materias
     * (perdidas, habilitadas o pendientes según el caso); en «mixto»,
     * {materias} son las N y {habilitadas} las H.
     */
    const TEXTOS = [
        'promovido'        => ['Promovido (sin pérdidas)',                'Felicitaciones, ha sido promovido al siguiente grado.'],
        'promovido_once'   => ['Promovido · grado 11',                    'Felicitaciones, aprobó el grado.'],
        'habilita'         => ['Debe habilitar (aún sin resultado)',      'Debe habilitar: {materias}.'],
        'reprobado'        => ['No promovido (3 o más áreas)',            'No es promovido al siguiente grado.'],
        'habilito'         => ['Habilitó todo (H)',                       'Habilitó {materias}. Es promovido al siguiente grado.'],
        'habilito_once'    => ['Habilitó todo (H) · grado 11',            'Habilitó {materias}. Aprobó el grado.'],
        'compromiso'       => ['No habilitó alguna (N)',                  'Es promovido al siguiente grado con compromiso académico en: {materias}.'],
        'compromiso_once'  => ['No habilitó alguna (N) · grado 11',       'Aprobó el grado con compromiso académico en: {materias}.'],
        'mixto'            => ['Habilitó unas (H) y otras no (N)',        'Es promovido al siguiente grado con compromiso académico en: {materias}. Habilitó: {habilitadas}.'],
        'mixto_once'       => ['Habilitó unas (H) y otras no (N) · grado 11', 'Aprobó el grado con compromiso académico en: {materias}. Habilitó: {habilitadas}.'],
    ];

    private static ?array $textos = null;
    private static array $habilitaciones = [];

    /** Plantillas vigentes: las guardadas en parametros_sistema o, si no hay, las de TEXTOS. */
    public static function textos(): array
    {
        if (self::$textos !== null) return self::$textos;

        $guardados = [];
        try {
            $guardados = DB::table('parametros_sistema')->where('clave', 'like', 'obs_final.%')
                ->pluck('valor', 'clave')->all();
        } catch (\Throwable $e) {}

        $out = [];
        foreach (self::TEXTOS as $clave => [, $defecto]) {
            $v = trim((string) ($guardados['obs_final.' . $clave] ?? ''));
            $out[$clave] = $v !== '' ? $v : $defecto;
        }
        return self::$textos = $out;
    }

    public static function guardarTextos(array $valores, ?string $usuario): void
    {
        foreach (array_keys(self::TEXTOS) as $clave) {
            $v = trim((string) ($valores[$clave] ?? ''));
            DB::table('parametros_sistema')->updateOrInsert(
                ['clave' => 'obs_final.' . $clave],
                ['valor' => $v !== '' ? mb_substr($v, 0, 255) : null, 'actualizado_por' => $usuario, 'updated_at' => now()]
            );
        }
        self::$textos = null;
    }

    public static function texto(string $clave, array $materias = [], array $habilitadas = []): string
    {
        return str_replace(['{materias}', '{habilitadas}'], [implode(', ', $materias), implode(', ', $habilitadas)], self::textos()[$clave]);
    }

    /**
     * Habilitaciones del estudiante en el año activo: ['H' => [materias], 'N' => […], 'P' => […]]
     * o null si no está en el reporte. Se cargan todas de una vez (impresión masiva).
     */
    public static function habilitaciones(int $codigo): ?array
    {
        $anio = AnioAcademico::actual();
        if (!array_key_exists($anio, self::$habilitaciones)) {
            self::$habilitaciones[$anio] = [];
            if (Schema::hasTable('mat_habilitaciones')) {
                foreach (DB::table('mat_habilitaciones')->where('anio', $anio)->orderBy('id')->get() as $f) {
                    $lista = &self::$habilitaciones[$anio][(int) $f->CODIGO][$f->estado];
                    $lista ??= [];
                    if (!in_array($f->materia, $lista, true)) $lista[] = $f->materia;
                    unset($lista);
                }
            }
        }
        $h = self::$habilitaciones[$anio][$codigo] ?? null;
        return $h === null ? null : ['H' => $h['H'] ?? [], 'N' => $h['N'] ?? [], 'P' => $h['P'] ?? []];
    }

    /** Códigos de los estudiantes que están en el reporte de habilitaciones del año activo. */
    public static function codigosConHabilitacion(): array
    {
        if (!Schema::hasTable('mat_habilitaciones')) return [];
        return DB::table('mat_habilitaciones')->where('anio', AnioAcademico::actual())
            ->distinct()->pluck('CODIGO')->map(fn ($c) => (int) $c)->all();
    }

    /**
     * La observación solo se muestra cuando ya inició la entrega del boletín
     * del último período (B4) del año en curso.
     */
    public static function disponible(): bool
    {
        $inicio = DB::table('FECHAS')->where('CODIGO_FECHA', 'B4')->value('INICIO');
        if (!$inicio) return false;

        $inicio = Carbon::parse($inicio);
        return $inicio->year === AnioAcademico::actual() && $inicio->lte(now());
    }

    /**
     * @param array       $areasCalc [areaId => ['nombre', 'materias' => [matId => ['data' => [...], 'media']], 'promedio']]
     * @return array{tipo: string, texto: string, areas: string[], materias: string[]}|null
     */
    public static function calcular(array $areasCalc, string $nivel, ?string $curso, ?int $codigo = null): ?array
    {
        $esOnce = (int) preg_replace('/\D/', '', $curso ?? '') === 11;
        $once   = $esOnce ? '_once' : '';

        // El reporte de habilitaciones manda sobre las notas (va antes de EXCLUIDOS:
        // ya no depende de las notas faltantes).
        if ($codigo !== null && ($hab = self::habilitaciones($codigo)) !== null) {
            // Todavía con materias sin resultado (P): sigue debiendo habilitarlas
            if ($hab['P']) {
                return ['tipo' => 'habilita', 'texto' => self::texto('habilita', $hab['P']),
                        'areas' => [], 'materias' => $hab['P']];
            }
            if ($hab['N'] && $hab['H']) {
                return ['tipo' => 'compromiso', 'texto' => self::texto('mixto' . $once, $hab['N'], $hab['H']),
                        'areas' => [], 'materias' => $hab['N']];
            }
            if ($hab['N']) {
                return ['tipo' => 'compromiso', 'texto' => self::texto('compromiso' . $once, $hab['N']),
                        'areas' => [], 'materias' => $hab['N']];
            }
            return ['tipo' => 'habilito', 'texto' => self::texto('habilito' . $once, $hab['H']),
                    'areas' => [], 'materias' => $hab['H']];
        }

        if ($codigo !== null && in_array($codigo, self::EXCLUIDOS, true)) {
            return null;
        }

        $felicitacion = self::texto('promovido' . $once);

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
                'texto'    => self::texto('reprobado', $areasPerdidas),
                'areas'    => $areasPerdidas,
                'materias' => $materiasPerdidas,
            ];
        }

        if (!empty($materiasPerdidas) || !empty($areasPerdidas)) {
            return [
                'tipo'     => 'habilita',
                'texto'    => self::texto('habilita', $materiasPerdidas ?: $areasPerdidas),
                'areas'    => $areasPerdidas,
                'materias' => $materiasPerdidas,
            ];
        }

        return ['tipo' => 'promovido', 'texto' => $felicitacion, 'areas' => [], 'materias' => []];
    }
}
