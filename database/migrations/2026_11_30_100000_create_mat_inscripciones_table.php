<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Expediente de cada estudiante en el proceso de admisión y matrícula de un año.
 * Los nuevos no tienen CODIGO hasta que secretaría autoriza la matrícula (se
 * reserva aquí); solo pasan a ESTUDIANTES / INFO_PADRES / INFO_ACADEM al firmar.
 * Las tablas mat_* también las usa el subdominio matriculascbi.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mat_inscripciones', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedSmallInteger('anio');                 // año lectivo al que se matricula
            $table->enum('tipo', ['nuevo', 'antiguo'])->default('nuevo');

            // Código reservado al autorizar (nuevos) o el de siempre (antiguos)
            $table->integer('CODIGO')->nullable()->unique();

            // Resumen para buscar y listar; se sincroniza desde `datos` al guardar
            $table->string('documento_tipo', 10)->nullable();     // RC, TI, CC, CE, PEP
            $table->string('documento', 20)->nullable();
            $table->date('fecha_nacimiento')->nullable();
            $table->string('nombre_completo', 160);
            $table->tinyInteger('grado')->nullable();             // -2 Pre-Jardín … 11 Undécimo

            $table->string('estado', 30)->default('inscrito');

            // Formulario completo con los MISMOS nombres de columna del portal
            // (APELLIDO1, CC_MADRE, INS_5…), para copiarlo sin traducción al firmar.
            $table->json('datos')->nullable();

            $table->string('drive_folder_id', 80)->nullable();

            $table->string('autorizado_por', 100)->nullable();
            $table->dateTime('autorizado_at')->nullable();
            $table->string('firmado_por', 100)->nullable();       // quién registró la firma en el portal
            $table->dateTime('firmado_at')->nullable();

            $table->string('creado_por', 100)->nullable();
            $table->timestamps();

            $table->unique(['anio', 'documento']);
            $table->index('estado');
            $table->index('nombre_completo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mat_inscripciones');
    }
};
