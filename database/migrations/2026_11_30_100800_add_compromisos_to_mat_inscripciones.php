<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Compromisos de la matrícula: [{"texto": "...", "tiempo": "..."}]. Se registran
 * en el perfil antes de enviar la orden, llegan en el correo y se imprimen en el
 * contrato como condicionamientos.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mat_inscripciones', function (Blueprint $table) {
            $table->json('compromisos')->nullable()->after('observaciones');
        });
    }

    public function down(): void
    {
        Schema::table('mat_inscripciones', function (Blueprint $table) {
            $table->dropColumn('compromisos');
        });
    }
};
