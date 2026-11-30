<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Paso 3: relaciones cruzadas que no pudieron crearse antes.
 * - unidades.jefe_empleado_id → empleados (el jefe de una unidad es un empleado)
 * - users.empleado_id → empleados
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('unidades', function (Blueprint $table) {
            $table->foreign('jefe_empleado_id')->references('id')->on('empleados')->nullOnDelete();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreign('empleado_id')->references('id')->on('empleados')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['empleado_id']);
        });

        Schema::table('unidades', function (Blueprint $table) {
            $table->dropForeign(['jefe_empleado_id']);
        });
    }
};
