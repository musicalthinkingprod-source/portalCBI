<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Costos del contrato de matrícula por estudiante y año (matrícula, pensión
 * mensual y bibliobanco). Vienen de los Excel de tesorería: los antiguos se
 * identifican por CODIGO y los nuevos por su inscripción.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mat_costos', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('anio');
            $table->enum('tipo', ['antiguo', 'nuevo']);
            $table->unsignedInteger('CODIGO')->nullable();
            $table->unsignedInteger('inscripcion_id')->nullable();
            $table->foreign('inscripcion_id')->references('id')->on('mat_inscripciones')->nullOnDelete();
            $table->string('nombre', 150)->nullable();
            $table->string('grado', 5)->nullable();
            $table->unsignedInteger('matricula')->nullable();
            $table->unsignedInteger('pension')->nullable();
            $table->unsignedInteger('bibliobanco')->nullable();
            $table->string('archivo', 150)->nullable();
            $table->timestamps();

            $table->unique(['anio', 'CODIGO']);
            $table->unique(['anio', 'inscripcion_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mat_costos');
    }
};
