<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Paso 7: boletas de permiso, adjuntos, aprobaciones y libro de vacaciones.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tipos_boleta', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 20)->unique();
            $table->string('nombre', 100);
            $table->boolean('con_goce')->default(true);
            $table->boolean('descuenta_vacacion')->default(false);
            $table->boolean('requiere_adjunto')->default(false);
            $table->boolean('requiere_aprobacion_jefe')->default(true);
            $table->unsignedSmallInteger('max_horas_mes')->nullable();
            $table->foreignId('plantilla_id')->nullable()->constrained('plantillas');
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        Schema::create('boletas', function (Blueprint $table) {
            $table->id();
            $table->string('numero', 30)->unique();
            $table->foreignId('empleado_id')->constrained('empleados');
            $table->foreignId('tipo_boleta_id')->constrained('tipos_boleta');
            $table->dateTime('fecha_inicio');
            $table->dateTime('fecha_fin');
            $table->decimal('dias', 5, 2)->default(0);
            $table->decimal('horas', 5, 2)->default(0);
            $table->text('motivo');
            $table->string('lugar', 200)->nullable();
            $table->string('estado', 20)->default('pendiente_jefe');
            $table->string('pdf_path')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['empleado_id', 'estado']);
            $table->index(['estado', 'created_at']);
        });

        Schema::create('boleta_adjuntos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boleta_id')->constrained('boletas')->cascadeOnDelete();
            $table->string('archivo_path');
            $table->string('nombre_original');
            $table->string('mime', 100);
            $table->foreignId('subido_por')->constrained('users');
            $table->timestamps();
        });

        Schema::create('boleta_aprobaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boleta_id')->constrained('boletas')->cascadeOnDelete();
            $table->string('etapa', 10);
            $table->foreignId('user_id')->constrained('users');
            $table->string('decision', 20);
            $table->text('observacion')->nullable();
            $table->dateTime('decidido_at');
            $table->timestamps();
        });

        Schema::create('vacacion_movimientos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empleado_id')->constrained('empleados');
            $table->unsignedSmallInteger('gestion');
            $table->string('tipo', 20);
            $table->decimal('dias', 5, 2); // positivo suma, negativo resta
            $table->foreignId('boleta_id')->nullable()->constrained('boletas');
            $table->string('observacion')->nullable();
            $table->foreignId('creado_por')->constrained('users');
            $table->timestamps();

            $table->index(['empleado_id', 'gestion']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vacacion_movimientos');
        Schema::dropIfExists('boleta_aprobaciones');
        Schema::dropIfExists('boleta_adjuntos');
        Schema::dropIfExists('boletas');
        Schema::dropIfExists('tipos_boleta');
    }
};
