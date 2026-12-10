<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Habilita 2026 en certificados e informes anuales: agrega CURSO_2026 y lo llena
     * con el curso actual (ESTUDIANTES.CURSO) de quienes tienen notas en NOTAS_2026.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE ESTUDIANTES_CURSOS_ANUAL ADD COLUMN CURSO_2026 varchar(4) NOT NULL DEFAULT ''");

        DB::statement("
            UPDATE ESTUDIANTES_CURSOS_ANUAL eca
            JOIN ESTUDIANTES e ON e.CODIGO = eca.CODIGO_ALUM
            SET eca.CURSO_2026 = e.CURSO
            WHERE eca.CODIGO_ALUM IN (SELECT DISTINCT CODIGO_ALUM FROM NOTAS_2026)
        ");

        DB::statement("
            INSERT INTO ESTUDIANTES_CURSOS_ANUAL (CODIGO_ALUM, CURSO_2024, CURSO_2025, CURSO_2026)
            SELECT e.CODIGO, '', '', e.CURSO
            FROM ESTUDIANTES e
            WHERE e.CODIGO IN (SELECT DISTINCT CODIGO_ALUM FROM NOTAS_2026)
              AND e.CODIGO NOT IN (SELECT CODIGO_ALUM FROM ESTUDIANTES_CURSOS_ANUAL)
        ");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE ESTUDIANTES_CURSOS_ANUAL DROP COLUMN CURSO_2026");
    }
};
