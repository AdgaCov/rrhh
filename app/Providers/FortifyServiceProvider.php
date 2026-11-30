<?php

namespace App\Providers;

use App\Actions\Fortify\ResetUserPassword;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Laravel\Fortify\Features;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->configureActions();
        $this->configureAuthentication();
        $this->configureViews();
        $this->configureRateLimiting();
    }

    private function configureActions(): void
    {
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
    }

    /**
     * Login por username con las reglas del sistema:
     * cuenta activa, bloqueo temporal tras varios intentos fallidos,
     * y registro en auditoría de ingresos e intentos fallidos.
     */
    private function configureAuthentication(): void
    {
        Fortify::authenticateUsing(function (Request $request) {
            $username = Str::lower(trim((string) $request->input('username')));
            $user = User::where('username', $username)->first();

            if (! $user) {
                activity('auth')
                    ->withProperties(['username' => $username, 'ip' => $request->ip()])
                    ->event('login_fallido')
                    ->log('Intento de ingreso con usuario inexistente');

                return null;
            }

            if ($user->estaBloqueado()) {
                throw ValidationException::withMessages([
                    'username' => __('Cuenta bloqueada temporalmente por intentos fallidos. Intente de nuevo a las :hora.', [
                        'hora' => $user->bloqueado_hasta->format('H:i'),
                    ]),
                ]);
            }

            if (! Hash::check((string) $request->input('password'), $user->password)) {
                $user->registrarIntentoFallido();

                activity('auth')
                    ->performedOn($user)
                    ->withProperties(['ip' => $request->ip()])
                    ->event('login_fallido')
                    ->log('Contraseña incorrecta');

                return null;
            }

            if (! $user->activo) {
                throw ValidationException::withMessages([
                    'username' => __('La cuenta está desactivada. Comuníquese con RRHH.'),
                ]);
            }

            $user->registrarAccesoExitoso();

            activity('auth')
                ->performedOn($user)
                ->causedBy($user)
                ->withProperties(['ip' => $request->ip()])
                ->event('login')
                ->log('Ingreso al sistema');

            return $user;
        });
    }

    private function configureViews(): void
    {
        Fortify::loginView(fn (Request $request) => Inertia::render('auth/Login', [
            'canResetPassword' => Features::enabled(Features::resetPasswords()),
            'status' => $request->session()->get('status'),
        ]));

        Fortify::resetPasswordView(fn (Request $request) => Inertia::render('auth/ResetPassword', [
            'email' => $request->email,
            'token' => $request->route('token'),
            'passwordRules' => Password::defaults()->toPasswordRulesString(),
        ]));

        Fortify::requestPasswordResetLinkView(fn (Request $request) => Inertia::render('auth/ForgotPassword', [
            'status' => $request->session()->get('status'),
        ]));

        Fortify::twoFactorChallengeView(fn () => Inertia::render('auth/TwoFactorChallenge'));

        Fortify::confirmPasswordView(fn () => Inertia::render('auth/ConfirmPassword'));
    }

    private function configureRateLimiting(): void
    {
        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });

        RateLimiter::for('passkeys', function (Request $request) {
            return Limit::perMinute(10)->by(
                ($request->input('credential.id') ?: $request->session()->getId()).'|'.$request->ip(),
            );
        });
    }
}
