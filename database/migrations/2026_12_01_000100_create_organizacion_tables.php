<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Paso 2: sedes, cargos, unidades (todavía sin jefe_empleado_id) y empleados.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sedes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 150);
            $table->string('direccion')->nullable();
            $table->string('departamento', 50);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        Schema::create('cargos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 150);
            $table->text('descripcion')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        Schema::create('unidades', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 150);
            $table->string('sigla', 20)->nullable();
            $table->foreignId('unidad_padre_id')->nullable()->constrained('unidades')->nullOnDelete();
            $table->foreignId('sede_id')->constrained('sedes');
            // FK a empleados en la migración de relaciones (paso 3).
            $table->unsignedBigInteger('jefe_empleado_id')->nullable()->index();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        Schema::create('empleados', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_biometrico', 20)->unique();
            $table->string('ci', 20)->unique();
            $table->string('ci_expedido', 10)->nullable();
            $table->string('nombres', 100);
            $table->string('apellido_paterno', 100)->nullable();
            $table->string('apellido_materno', 100)->nullable();
            $table->date('fecha_nacimiento')->nullable();
            $table->string('telefono', 30)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('direccion')->nullable();
            $table->string('foto_path')->nullable();
            $table->foreignId('sede_id')->constrained('sedes');
            $table->foreignId('unidad_id')->constrained('unidades');
            $table->foreignId('cargo_id')->constrained('cargos');
            $table->string('tipo_contrato', 30);
            $table->date('fecha_ingreso');
            $table->date('fecha_baja')->nullable();
            $table->text('motivo_baja')->nullable();
            $table->string('estado', 20)->default('activo')->index();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('empleados');
        Schema::dropIfExists('unidades');
        Schema::dropIfExists('cargos');
        Schema::dropIfExists('sedes');
    }
};
