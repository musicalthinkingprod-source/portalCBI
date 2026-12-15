<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Resultado de las habilitaciones de fin de año (Reporte Habilitaciones.xlsx).
     * De aquí salen los compromisos de la orden de matrícula del año siguiente:
     * H → «HABILITÓ: …»; N/F → «PROMOVIDO CON COMPROMISO ACADÉMICO EN: …».
     */
    public function up(): void
    {
        Schema::create('mat_habilitaciones', function (Blueprint $table) {
            $table->id();
            $table->smallInteger('anio');            // año lectivo de la habilitación (2026)
            $table->integer('CODIGO');
            $table->string('curso', 4)->nullable();
            $table->string('materia', 80);
            $table->char('estado', 1);               // H habilitó · N no habilitó · F no asistió · P pendiente
            $table->decimal('nota', 3, 1)->nullable();
            $table->string('cargado_por', 25)->nullable();
            $table->timestamps();

            $table->unique(['anio', 'CODIGO', 'materia']);
            $table->index(['anio', 'CODIGO']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mat_habilitaciones');
    }
};
