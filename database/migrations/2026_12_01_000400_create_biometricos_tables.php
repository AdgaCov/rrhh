<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Paso 5: equipos biométricos, enrolamiento, cola de comandos e importaciones.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('biometricos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->foreignId('sede_id')->constrained('sedes');
            $table->string('numero_serie', 50)->unique();
            $table->string('modelo', 50)->nullable();
            $table->string('ip', 45)->nullable();
            $table->unsignedSmallInteger('puerto')->default(4370);
            $table->string('comm_key', 50)->nullable();
            $table->string('modo', 10)->default('push');
            $table->dateTime('ultimo_contacto_at')->nullable();
            $table->dateTime('ultima_sincronizacion_at')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        Schema::create('biometrico_empleados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('biometrico_id')->constrained('biometricos')->cascadeOnDelete();
            $table->foreignId('empleado_id')->constrained('empleados');
            $table->boolean('tiene_huella')->default(false);
            $table->boolean('tiene_rostro')->default(false);
            $table->boolean('tiene_tarjeta')->default(false);
            $table->dateTime('sincronizado_at')->nullable();
            $table->timestamps();

            $table->unique(['biometrico_id', 'empleado_id']);
        });

        Schema::create('biometrico_comandos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('biometrico_id')->constrained('biometricos')->cascadeOnDelete();
            $table->text('comando');
            $table->string('estado', 20)->default('pendiente');
            $table->text('respuesta')->nullable();
            $table->dateTime('enviado_at')->nullable();
            $table->dateTime('respondido_at')->nullable();
            $table->foreignId('creado_por')->nullable()->constrained('users');
            $table->timestamps();

            $table->index(['biometrico_id', 'estado']);
        });

        Schema::create('importaciones', function (Blueprint $table) {
            $table->id();
            $table->string('tipo', 40);
            $table->foreignId('plantilla_id')->nullable()->constrained('plantillas');
            $table->string('archivo_path');
            $table->string('estado', 20)->default('procesando');
            $table->unsignedInteger('total_filas')->default(0);
            $table->unsignedInteger('filas_ok')->default(0);
            $table->unsignedInteger('filas_error')->default(0);
            $table->json('errores')->nullable();
            $table->foreignId('subido_por')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('importaciones');
        Schema::dropIfExists('biometrico_comandos');
        Schema::dropIfExists('biometrico_empleados');
        Schema::dropIfExists('biometricos');
    }
};
