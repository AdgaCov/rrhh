<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Paso 4: plantillas, file del empleado, movimientos y credenciales.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plantillas', function (Blueprint $table) {
            $table->id();
            $table->string('tipo', 40)->index();
            $table->string('nombre', 150);
            $table->string('archivo_path');
            $table->unsignedSmallInteger('version')->default(1);
            $table->json('campos')->nullable();
            $table->boolean('activa')->default(true);
            $table->foreignId('subido_por')->constrained('users');
            $table->timestamps();
        });

        Schema::create('tipos_documento', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 150);
            $table->string('categoria', 30);
            $table->boolean('obligatorio')->default(false);
            $table->boolean('requiere_vencimiento')->default(false);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        Schema::create('documentos_empleado', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empleado_id')->constrained('empleados');
            $table->foreignId('tipo_documento_id')->constrained('tipos_documento');
            $table->string('titulo', 200);
            $table->string('archivo_path');
            $table->string('nombre_original');
            $table->string('mime', 100);
            $table->unsignedBigInteger('tamano_bytes');
            $table->char('hash_sha256', 64)->index();
            $table->date('fecha_emision')->nullable();
            $table->date('fecha_vencimiento')->nullable()->index();
            $table->unsignedSmallInteger('version')->default(1);
            $table->foreignId('reemplaza_id')->nullable()->constrained('documentos_empleado')->nullOnDelete();
            $table->boolean('visible_empleado')->default(true);
            $table->foreignId('subido_por')->constrained('users');
            $table->text('observacion')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['empleado_id', 'tipo_documento_id']);
        });

        Schema::create('empleado_movimientos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empleado_id')->constrained('empleados');
            $table->string('tipo', 30);
            $table->foreignId('unidad_id')->nullable()->constrained('unidades');
            $table->foreignId('cargo_id')->nullable()->constrained('cargos');
            $table->date('fecha');
            $table->foreignId('documento_id')->nullable()->constrained('documentos_empleado')->nullOnDelete();
            $table->text('observacion')->nullable();
            $table->foreignId('creado_por')->constrained('users');
            $table->timestamps();

            $table->index(['empleado_id', 'fecha']);
        });

        Schema::create('credenciales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empleado_id')->constrained('empleados');
            $table->string('numero', 30)->unique();
            $table->uuid('codigo_verificacion')->unique();
            $table->foreignId('plantilla_id')->nullable()->constrained('plantillas');
            $table->date('fecha_emision');
            $table->date('fecha_vencimiento');
            $table->string('estado', 20)->default('vigente');
            $table->text('motivo_anulacion')->nullable();
            $table->string('pdf_path')->nullable();
            $table->foreignId('emitido_por')->constrained('users');
            $table->timestamps();

            $table->index(['empleado_id', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('credenciales');
        Schema::dropIfExists('empleado_movimientos');
        Schema::dropIfExists('documentos_empleado');
        Schema::dropIfExists('tipos_documento');
        Schema::dropIfExists('plantillas');
    }
};
