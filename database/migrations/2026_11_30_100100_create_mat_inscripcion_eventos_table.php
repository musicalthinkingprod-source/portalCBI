<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Historial de cada inscripción: quién hizo qué y cuándo (portal o familia). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mat_inscripcion_eventos', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('inscripcion_id');
            $table->string('accion', 60);
            $table->string('estado_anterior', 30)->nullable();
            $table->string('estado_nuevo', 30)->nullable();
            $table->text('observacion')->nullable();
            $table->string('usuario', 100)->nullable();           // USER del portal o 'familia'
            $table->timestamp('created_at')->useCurrent();

            $table->index('inscripcion_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mat_inscripcion_eventos');
    }
};
