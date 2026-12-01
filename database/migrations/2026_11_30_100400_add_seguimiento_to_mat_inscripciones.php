<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Hitos del lado de la familia para el seguimiento: cuándo se habilitó la
 * matrícula, si la familia ya entró al subdominio y cuándo envió.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mat_inscripciones', function (Blueprint $table) {
            $table->dateTime('orden_at')->nullable()->after('drive_folder_id');
            $table->string('orden_por', 100)->nullable()->after('orden_at');
            $table->dateTime('familia_ingreso_at')->nullable()->after('orden_por');   // último ingreso al subdominio
            $table->dateTime('enviada_at')->nullable()->after('familia_ingreso_at');
        });
    }

    public function down(): void
    {
        Schema::table('mat_inscripciones', function (Blueprint $table) {
            $table->dropColumn(['orden_at', 'orden_por', 'familia_ingreso_at', 'enviada_at']);
        });
    }
};
