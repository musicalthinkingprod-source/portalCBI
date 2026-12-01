<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Datos de la orden de matrícula (formato CBI-FPSYOM001): si el antiguo aprobó
 * y es promovido o no aprobó y debe cursar de nuevo, y los condicionamientos
 * de bibliobanco y saldo de cartera.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mat_inscripciones', function (Blueprint $table) {
            $table->enum('promocion', ['aprobo', 'no_aprobo'])->nullable()->after('compromisos');
            $table->string('bibliobanco', 150)->nullable()->after('promocion');
            $table->string('saldo_cartera', 150)->nullable()->after('bibliobanco');
        });
    }

    public function down(): void
    {
        Schema::table('mat_inscripciones', function (Blueprint $table) {
            $table->dropColumn(['promocion', 'bibliobanco', 'saldo_cartera']);
        });
    }
};
