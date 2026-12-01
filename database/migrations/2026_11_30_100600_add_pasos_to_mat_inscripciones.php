<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Pasos del formulario que la familia ya guardó en el subdominio ({"estudiante": true, …}). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mat_inscripciones', function (Blueprint $table) {
            $table->json('pasos')->nullable()->after('datos');
        });
    }

    public function down(): void
    {
        Schema::table('mat_inscripciones', function (Blueprint $table) {
            $table->dropColumn('pasos');
        });
    }
};
