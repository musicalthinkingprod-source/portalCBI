<?php

namespace App\Support;

use App\Models\MatInscripcion;
use Illuminate\Support\Facades\DB;

/**
 * Cómo quedaría una inscripción firmada en las tablas oficiales
 * (ESTUDIANTES, INFO_PADRES, INFO_ACADEM), con avisos de lo que no cabe en
 * las columnas legacy (varchar cortos, cédulas en INT, celulares en BIGINT).
 *
 * Por ahora solo arma la vista previa: la copia real espera la decisión de
 * cuándo pasan los estudiantes del año siguiente a los listados.
 */
class MatriculaOficial
{
    const TABLAS = ['ESTUDIANTES', 'INFO_PADRES', 'INFO_ACADEM'];

    /** Columnas de ESTUDIANTES que salen del formulario tal cual. */
    const CAMPOS_ESTUDIANTE = ['NOMBRE1', 'NOMBRE2', 'APELLIDO1', 'APELLIDO2', 'LUG_NACIMIENTO', 'FECH_NACIMIENTO',
        'LUG_EXPED', 'DIRECCION', 'ESTRATO', 'BARRIO', 'EPS', 'RH', 'ALERG', 'ENFER', 'ACUDIENTE', 'REG_CIVIL', 'TAR_ID',
        'GAFAS', 'CURSO', 'SEDE'];

    /** [tabla => [columna => [tipo, largo]]] leído de la base (una vez por petición). */
    private static array $esquema = [];

    public static function columnas(string $tabla): array
    {
        if (!isset(self::$esquema[$tabla])) {
            self::$esquema[$tabla] = [];
            foreach (DB::select("SHOW COLUMNS FROM `$tabla`") as $c) {
                preg_match('/^(\w+)(?:\((\d+)\))?/', $c->Type, $m);
                self::$esquema[$tabla][$c->Field] = [$m[1], isset($m[2]) ? (int) $m[2] : null];
            }
        }

        return self::$esquema[$tabla];
    }

    /**
     * [tabla => [columna => valor]] y una lista de avisos
     * ("EMAIL_ACUD: 34 caracteres, la columna admite 29").
     */
    public static function vistaPrevia(MatInscripcion $ins): array
    {
        $d = $ins->datos ?? [];
        $v = fn ($k) => ($x = trim((string) ($d[$k] ?? ''))) === '' ? null : $x;

        $filas = [
            'ESTUDIANTES' => ['CODIGO' => $ins->CODIGO]
                + array_combine(self::CAMPOS_ESTUDIANTE, array_map($v, self::CAMPOS_ESTUDIANTE))
                + [
                    'FECH_MATRICULA' => $ins->firmado_at?->toDateString() ?? now()->toDateString(),
                    'GRADO'          => $ins->grado,
                    'EDAD'           => $ins->fecha_nacimiento?->age,
                    'ESTADO'         => 'MATRICULADO',
                    'RET_CART' => 0, 'RET_ACAD' => 0, 'RET_CONV' => 0, 'RET_RECT' => 0,
                    'OBSERV_FINAL'   => '',
                ],
            'INFO_PADRES' => ['CODIGO' => $ins->CODIGO],
            'INFO_ACADEM' => ['CODIGO' => $ins->CODIGO],
        ];
        // Documento: TI, cédula, CE, PEP o pasaporte → TAR_ID; registro civil → REG_CIVIL.
        // Si antes se tenía el otro número (p. ej. el RC de quien ya tiene TI), se conserva.
        if ($num = $v('NUM_DOC')) {
            $codigo = config('matriculas.tipo_documento_codigo', [])[$d['TIPO_DOC'] ?? ''] ?? $ins->documento_tipo;
            $filas['ESTUDIANTES'][$codigo === 'RC' ? 'REG_CIVIL' : 'TAR_ID'] = $num;
        }

        // Columnas obligatorias que no admiten NULL
        $filas['ESTUDIANTES']['NOMBRE2']   ??= '';
        $filas['ESTUDIANTES']['APELLIDO2'] ??= '';

        foreach (array_keys(self::columnas('INFO_PADRES')) as $col) {
            if ($col !== 'CODIGO') {
                $filas['INFO_PADRES'][$col] = $v($col);
            }
        }
        foreach (array_keys(self::columnas('INFO_ACADEM')) as $col) {
            if ($col !== 'CODIGO') {
                $filas['INFO_ACADEM'][$col] = $v($col);
            }
        }

        $avisos = [];
        foreach ($filas as $tabla => &$fila) {
            $cols = self::columnas($tabla);
            foreach ($fila as $col => $valor) {
                if (!isset($cols[$col])) {
                    unset($fila[$col]);
                    continue;
                }
                if ($valor === null || $valor === '') {
                    continue;
                }
                [$tipo, $largo] = $cols[$col];
                if (in_array($tipo, ['int', 'bigint', 'tinyint', 'smallint'], true)) {
                    $max = ['tinyint' => 127, 'smallint' => 32767, 'int' => 2147483647, 'bigint' => PHP_INT_MAX][$tipo];
                    if (!is_numeric($valor) || abs((float) $valor) > $max) {
                        $avisos[] = "$tabla.$col: «{$valor}» no cabe en un número {$tipo}" . ($tipo === 'int' ? ' (máximo 2.147.483.647)' : '') . '.';
                    }
                } elseif ($largo && mb_strlen((string) $valor) > $largo) {
                    $avisos[] = "$tabla.$col: " . mb_strlen((string) $valor) . " caracteres, la columna admite {$largo} («" . mb_substr((string) $valor, 0, $largo) . "…»).";
                }
            }
        }
        unset($fila);

        if (!$ins->CODIGO) {
            $avisos[] = 'Aún no tiene código: se asigna al autorizar la matrícula.';
        } elseif (DB::table('ESTUDIANTES')->where('CODIGO', $ins->CODIGO)->exists()) {
            $avisos[] = "El código {$ins->CODIGO} ya existe en ESTUDIANTES.";
        }

        return ['filas' => $filas, 'avisos' => $avisos];
    }

    /** Cursos y sedes que existen hoy, para elegir al formalizar la firma. */
    public static function opcionesCursoSede(?int $grado): array
    {
        $cursos = DB::table('ESTUDIANTES')->where('GRADO', $grado)->whereNotNull('CURSO')->where('CURSO', '<>', '')
            ->distinct()->orderBy('CURSO')->pluck('CURSO')->map(fn ($c) => trim($c))->unique()->values()->all();
        if (!$cursos) {
            $cursos = [match (true) { $grado === -2 => 'PJ', $grado === -1 => 'J', $grado === 0 => 'T', default => (string) $grado }];
        }
        $sedes = DB::table('ESTUDIANTES')->whereNotNull('SEDE')->where('SEDE', '<>', '')
            ->distinct()->orderBy('SEDE')->pluck('SEDE')->all();

        return [$cursos, $sedes];
    }
}
