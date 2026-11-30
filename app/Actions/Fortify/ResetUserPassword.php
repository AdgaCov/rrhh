<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\ResetsUserPasswords;

class ResetUserPassword implements ResetsUserPasswords
{
    use PasswordValidationRules;

    /**
     * Validate and reset the user's forgotten password.
     *
     * @param  array<string, string>  $input
     */
    public function reset(User $user, array $input): void
    {
        Validator::make($input, [
            'password' => $this->passwordRules(),
        ])->validate();

        // El usuario eligió su propia contraseña: ya no se le exige cambiarla
        // y se levanta cualquier bloqueo por intentos fallidos.
        $user->forceFill([
            'password' => $input['password'],
            'debe_cambiar_password' => false,
            'intentos_fallidos' => 0,
            'bloqueado_hasta' => null,
        ])->save();
    }
}
