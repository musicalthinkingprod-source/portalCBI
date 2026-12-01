<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Examen y entrevista cuelgan de la inscripción del aspirante. */
return new class extends Migration
{
    public function up(): void
    {
        foreach (['admision_evaluaciones', 'admision_entrevistas'] as $tabla) {
            Schema::table($tabla, function (Blueprint $table) {
                $table->unsignedInteger('inscripcion_id')->nullable()->after('id');
                $table->index('inscripcion_id');
            });
        }
    }

    public function down(): void
    {
        foreach (['admision_evaluaciones', 'admision_entrevistas'] as $tabla) {
            Schema::table($tabla, function (Blueprint $table) {
                $table->dropIndex(['inscripcion_id']);
                $table->dropColumn('inscripcion_id');
            });
        }
    }
};
