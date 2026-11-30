<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Paso 9: marcaciones.correccion_id → correcciones_marcacion (referencia cruzada).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('marcaciones', function (Blueprint $table) {
            $table->foreign('correccion_id')->references('id')->on('correcciones_marcacion')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('marcaciones', function (Blueprint $table) {
            $table->dropForeign(['correccion_id']);
        });
    }
};
