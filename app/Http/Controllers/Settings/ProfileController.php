<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    /**
     * Muestra el perfil: datos del empleado (solo lectura) y email editable.
     */
    public function edit(Request $request): Response
    {
        $empleado = $request->user()->empleado?->load(['cargo:id,nombre', 'unidad:id,nombre', 'sede:id,nombre']);

        return Inertia::render('settings/Profile', [
            'empleado' => $empleado ? [
                'nombre_completo' => $empleado->nombre_completo,
                'ci' => trim($empleado->ci.' '.$empleado->ci_expedido),
                'cargo' => $empleado->cargo?->nombre,
                'unidad' => $empleado->unidad?->nombre,
                'sede' => $empleado->sede?->nombre,
                'fecha_ingreso' => $empleado->fecha_ingreso?->format('d/m/Y'),
            ] : null,
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Perfil actualizado.']);

        return to_route('profile.edit');
    }
}
