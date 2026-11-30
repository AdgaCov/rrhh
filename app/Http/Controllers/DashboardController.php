<?php

namespace App\Http\Controllers;

use App\Enums\EstadoBoleta;
use App\Enums\EstadoEmpleado;
use App\Models\Biometrico;
use App\Models\Boleta;
use App\Models\DocumentoEmpleado;
use App\Models\Empleado;
use App\Models\Marcacion;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $user = $request->user();
        $empleado = $user->empleado;

        $resumen = [];

        if ($user->can('empleados.gestionar')) {
            $resumen['empleados_activos'] = Empleado::where('estado', EstadoEmpleado::Activo)->count();
            $resumen['boletas_pendientes_rrhh'] = Boleta::where('estado', EstadoBoleta::PendienteRrhh)->count();
            $resumen['documentos_por_vencer'] = DocumentoEmpleado::whereNull('deleted_at')
                ->whereBetween('fecha_vencimiento', [today(), today()->addDays(30)])
                ->count();
            $resumen['biometricos_sin_contacto'] = Biometrico::where('activo', true)->get()
                ->filter->sinContacto()->count();
        }

        if ($empleado && $user->esJefe()) {
            $resumen['boletas_pendientes_jefe'] = Boleta::pendientesDeJefe($empleado)->count();
        }

        $misMarcaciones = $empleado
            ? Marcacion::validas()
                ->where('empleado_id', $empleado->id)
                ->whereDate('fecha_hora', today())
                ->orderBy('fecha_hora')
                ->pluck('fecha_hora')
                ->map(fn ($f) => $f->format('H:i'))
            : [];

        return Inertia::render('Dashboard', [
            'resumen' => $resumen,
            'misMarcacionesHoy' => $misMarcaciones,
            'tieneEmpleado' => (bool) $empleado,
        ]);
    }
}
