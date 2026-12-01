<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Soportes de la matrícula. El archivo vive en Google Drive, dentro de la
 * carpeta de la inscripción; aquí solo queda la referencia y la revisión.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mat_documentos', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('inscripcion_id');
            $table->string('clave', 40);                          // registro_civil, cc_madre… (config de matrículas)
            $table->string('nombre_archivo', 200)->nullable();
            $table->string('drive_file_id', 80)->nullable();
            $table->string('mime', 100)->nullable();
            $table->unsignedInteger('tamano')->nullable();

            $table->enum('estado', ['pendiente', 'aprobado', 'rechazado'])->default('pendiente');
            $table->string('motivo_rechazo', 500)->nullable();
            $table->string('revisado_por', 100)->nullable();
            $table->dateTime('revisado_at')->nullable();

            $table->string('subido_por', 100)->nullable();        // 'familia' o USER del portal
            $table->timestamps();

            $table->unique(['inscripcion_id', 'clave']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mat_documentos');
    }
};
