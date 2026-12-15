<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Parámetros generales del portal (clave → valor). El primero es el año
     * académico activo: reemplaza a date('Y') para que el paso de un año al
     * siguiente lo decida el colegio y no el calendario.
     */
    public function up(): void
    {
        Schema::create('parametros_sistema', function (Blueprint $table) {
            $table->string('clave', 60)->primary();
            $table->string('valor', 255)->nullable();
            $table->string('actualizado_por', 25)->nullable();
            $table->timestamp('updated_at')->nullable();
        });

        DB::table('parametros_sistema')->insert([
            'clave' => 'anio_academico', 'valor' => '2026', 'actualizado_por' => 'MIGRACION', 'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('parametros_sistema');
    }
};
