<?php

namespace App\Http\Controllers\Auth;

use App\Concerns\PasswordValidationRules;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

/** Cambio obligatorio de contraseña en el primer ingreso (o tras un reseteo de RRHH). */
class CambiarPasswordController extends Controller
{
    use PasswordValidationRules;

    public function edit(): Response
    {
        return Inertia::render('auth/CambiarPassword', [
            'passwordRules' => Password::defaults()->toPasswordRulesString(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string', 'current_password'],
            'password' => [...$this->passwordRules(), 'different:current_password'],
        ], [
            'password.different' => 'La nueva contraseña debe ser distinta de la actual.',
        ]);

        $request->user()->forceFill([
            'password' => $validated['password'],
            'debe_cambiar_password' => false,
        ])->save();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Contraseña actualizada.']);

        return redirect()->intended(config('fortify.home'));
    }
}
