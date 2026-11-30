<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Paso 8: marcaciones (todavía sin correccion_id), correcciones, asistencia diaria y configuraciones.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('marcaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('biometrico_id')->nullable()->constrained('biometricos');
            $table->string('codigo_biometrico', 20);
            $table->foreignId('empleado_id')->nullable()->constrained('empleados');
            $table->dateTime('fecha_hora');
            $table->string('tipo_verificacion', 20)->nullable();
            $table->unsignedTinyInteger('estado_equipo')->nullable();
            $table->string('origen', 20)->default('dispositivo');
            $table->boolean('anulada')->default(false);
            // FK a correcciones_marcacion en el paso 9.
            $table->unsignedBigInteger('correccion_id')->nullable()->index();
            $table->dateTime('created_at')->useCurrent();

            $table->unique(['biometrico_id', 'codigo_biometrico', 'fecha_hora'], 'marcaciones_unica');
            $table->index(['empleado_id', 'fecha_hora']);
        });

        Schema::create('correcciones_marcacion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empleado_id')->constrained('empleados');
            $table->string('tipo', 10); // agregar | anular
            $table->dateTime('fecha_hora')->nullable();
            $table->foreignId('marcacion_id')->nullable()->constrained('marcaciones');
            $table->text('motivo');
            $table->string('respaldo_path')->nullable();
            $table->foreignId('creado_por')->constrained('users');
            $table->timestamps();
        });

        Schema::create('asistencia_diaria', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empleado_id')->constrained('empleados');
            $table->date('fecha');
            $table->foreignId('horario_id')->nullable()->constrained('horarios');
            $table->foreignId('excepcion_id')->nullable()->constrained('excepciones_horario')->nullOnDelete();
            $table->time('entrada_esperada')->nullable();
            $table->time('salida_esperada')->nullable();
            $table->foreignId('marcacion_entrada_id')->nullable()->constrained('marcaciones');
            $table->foreignId('marcacion_salida_id')->nullable()->constrained('marcaciones');
            $table->time('entrada_real')->nullable();
            $table->time('salida_real')->nullable();
            $table->unsignedSmallInteger('minutos_atraso')->default(0);
            $table->unsignedSmallInteger('minutos_salida_anticipada')->default(0);
            $table->unsignedSmallInteger('minutos_extra')->default(0);
            $table->string('estado', 20);
            $table->foreignId('boleta_id')->nullable()->constrained('boletas')->nullOnDelete();
            $table->string('observacion')->nullable();
            $table->dateTime('procesado_at');
            $table->timestamps();

            $table->unique(['empleado_id', 'fecha']);
            $table->index(['fecha', 'estado']);
        });

        Schema::create('configuraciones', function (Blueprint $table) {
            $table->id();
            $table->string('clave', 100)->unique();
            $table->text('valor')->nullable();
            $table->string('descripcion')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('configuraciones');
        Schema::dropIfExists('asistencia_diaria');
        Schema::dropIfExists('correcciones_marcacion');
        Schema::dropIfExists('marcaciones');
    }
};
