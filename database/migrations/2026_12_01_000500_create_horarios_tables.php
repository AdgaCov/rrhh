<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Paso 6: horarios, detalle por día, asignaciones con vigencia, feriados y excepciones.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('horarios', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->unsignedSmallInteger('tolerancia_entrada_min')->default(0);
            $table->unsignedSmallInteger('tolerancia_salida_min')->default(0);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        Schema::create('horario_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('horario_id')->constrained('horarios')->cascadeOnDelete();
            $table->unsignedTinyInteger('dia_semana'); // 1 = lunes … 7 = domingo
            $table->boolean('es_laborable')->default(true);
            $table->time('hora_entrada')->nullable();
            $table->time('hora_salida')->nullable();
            $table->time('hora_entrada_2')->nullable();
            $table->time('hora_salida_2')->nullable();
            $table->timestamps();

            $table->unique(['horario_id', 'dia_semana']);
        });

        Schema::create('empleado_horarios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empleado_id')->constrained('empleados');
            $table->foreignId('horario_id')->constrained('horarios');
            $table->date('vigente_desde');
            $table->date('vigente_hasta')->nullable();
            $table->timestamps();

            $table->index(['empleado_id', 'vigente_desde']);
        });

        Schema::create('feriados', function (Blueprint $table) {
            $table->id();
            $table->date('fecha')->index();
            $table->string('nombre', 150);
            $table->string('alcance', 20)->default('nacional');
            $table->string('departamento', 50)->nullable();
            $table->timestamps();
        });

        Schema::create('excepciones_horario', function (Blueprint $table) {
            $table->id();
            $table->date('fecha')->index();
            $table->string('tipo', 30);
            $table->time('hora_entrada')->nullable();
            $table->time('hora_salida')->nullable();
            $table->string('alcance', 20);
            // Solo se llena la FK que corresponde al alcance; así MariaDB valida que exista.
            $table->foreignId('sede_id')->nullable()->constrained('sedes');
            $table->foreignId('unidad_id')->nullable()->constrained('unidades');
            $table->foreignId('empleado_id')->nullable()->constrained('empleados');
            $table->string('motivo', 200);
            $table->boolean('notificar')->default(false);
            $table->foreignId('creado_por')->constrained('users');
            $table->timestamps();

            $table->index(['fecha', 'alcance']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('excepciones_horario');
        Schema::dropIfExists('feriados');
        Schema::dropIfExists('empleado_horarios');
        Schema::dropIfExists('horario_detalles');
        Schema::dropIfExists('horarios');
    }
};
