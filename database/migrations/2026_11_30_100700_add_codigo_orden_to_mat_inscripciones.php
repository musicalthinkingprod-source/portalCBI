<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Código de orden de matrícula (K7QM-4TZP): se genera al emitir la orden, se
 * envía a la familia por correo y, junto con el documento del estudiante, es
 * lo que se pide para entrar a la página de matrículas.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mat_inscripciones', function (Blueprint $table) {
            $table->string('codigo_orden', 9)->nullable()->unique()->after('orden_por');
            $table->dateTime('orden_enviada_at')->nullable()->after('codigo_orden');
            $table->string('orden_enviada_a', 255)->nullable()->after('orden_enviada_at');
        });
    }

    public function down(): void
    {
        Schema::table('mat_inscripciones', function (Blueprint $table) {
            $table->dropUnique(['codigo_orden']);
            $table->dropColumn(['codigo_orden', 'orden_enviada_at', 'orden_enviada_a']);
        });
    }
};
