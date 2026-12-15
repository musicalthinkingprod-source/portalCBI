<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Año académico activo del portal (parámetro `anio_academico`).
 *
 * Todo lo que trabaja "sobre el año en curso" (NOTAS_{año}, OBSERVACIONES_{año},
 * planillas, calendario, salvavidas, PIAR…) debe usar AnioAcademico::actual()
 * en lugar de date('Y'): así el 1 de enero no cambia nada solo y el paso al año
 * siguiente se hace con el cierre de año (php artisan anio:cerrar).
 *
 * Lo que sí sigue el calendario (consecutivos de circulares y PQRS, nómina,
 * festivos, lotes de facturación) conserva date('Y').
 */
class AnioAcademico
{
    const CLAVE = 'anio_academico';

    private static ?int $cache = null;

    public static function actual(): int
    {
        if (self::$cache !== null) {
            return self::$cache;
        }

        $valor = null;
        try {
            $valor = DB::table('parametros_sistema')->where('clave', self::CLAVE)->value('valor');
        } catch (\Throwable $e) {
            // Tabla aún sin migrar: se usa el año del calendario.
        }

        return self::$cache = $valor ? (int) $valor : (int) date('Y');
    }

    public static function siguiente(): int
    {
        return self::actual() + 1;
    }

    /**
     * Años con NOTAS_{año} y columna CURSO_{año} en ESTUDIANTES_CURSOS_ANUAL, desde
     * $desde hasta el año activo (certificados e informes anuales).
     */
    public static function disponibles(int $desde = 2024): array
    {
        return array_values(array_filter(
            range($desde, self::actual()),
            fn ($a) => Schema::hasTable('NOTAS_' . $a) && Schema::hasColumn('ESTUDIANTES_CURSOS_ANUAL', 'CURSO_' . $a)
        ));
    }

    /** Estado en ESTUDIANTES de quien ya firmó la matrícula del año siguiente: «MATRICULADO 2027». */
    public static function estadoMatriculaSiguiente(?int $anio = null): string
    {
        return 'MATRICULADO ' . ($anio ?? self::siguiente());
    }

    public static function fijar(int $anio, ?string $usuario = null): void
    {
        DB::table('parametros_sistema')->updateOrInsert(
            ['clave' => self::CLAVE],
            ['valor' => (string) $anio, 'actualizado_por' => $usuario, 'updated_at' => now()]
        );
        self::$cache = $anio;
    }
}
