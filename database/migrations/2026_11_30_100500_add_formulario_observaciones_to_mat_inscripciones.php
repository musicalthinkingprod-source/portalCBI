<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Número del formulario de admisión vendido (01/26, 02/26…) y la nota de
 * seguimiento que secretaría lleva de cada aspirante (citaciones, novedades).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mat_inscripciones', function (Blueprint $table) {
            $table->string('formulario', 12)->nullable()->after('tipo');
            $table->date('formulario_fecha')->nullable()->after('formulario');
            $table->text('observaciones')->nullable()->after('estado');
            $table->index('formulario');
        });
    }

    public function down(): void
    {
        Schema::table('mat_inscripciones', function (Blueprint $table) {
            $table->dropIndex(['formulario']);
            $table->dropColumn(['formulario', 'formulario_fecha', 'observaciones']);
        });
    }
};
