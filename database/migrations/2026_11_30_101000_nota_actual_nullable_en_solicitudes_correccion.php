<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Una solicitud de corrección puede pedir una nota que todavía no existe
 * (el docente no la alcanzó a subir en ese período). Al aprobarla ya se crea
 * la nota, pero guardar la solicitud fallaba porque nota_actual no admitía NULL.
 * SQL directo: ->change() en Laravel 10 exige doctrine/dbal.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE solicitudes_correccion MODIFY nota_actual DECIMAL(4,1) NULL');
    }

    public function down(): void
    {
        DB::statement('UPDATE solicitudes_correccion SET nota_actual = 0 WHERE nota_actual IS NULL');
        DB::statement('ALTER TABLE solicitudes_correccion MODIFY nota_actual DECIMAL(4,1) NOT NULL');
    }
};
