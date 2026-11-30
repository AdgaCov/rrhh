<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Laravel\Fortify\Features;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_pantalla_de_login_se_muestra(): void
    {
        $this->get(route('login'))->assertOk();
    }

    public function test_el_usuario_ingresa_con_username(): void
    {
        $user = User::factory()->create();

        $response = $this->post(route('login.store'), [
            'username' => $user->username,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertNotNull($user->fresh()->ultimo_acceso_at);
        $this->assertTrue(Activity::where('event', 'login')->where('subject_id', $user->id)->exists());
    }

    public function test_el_username_no_distingue_mayusculas(): void
    {
        $user = User::factory()->create(['username' => 'maria.quispe']);

        $this->post(route('login.store'), ['username' => 'Maria.Quispe', 'password' => 'password']);

        $this->assertAuthenticatedAs($user);
    }

    public function test_no_ingresa_con_contrasena_incorrecta_y_cuenta_el_intento(): void
    {
        $user = User::factory()->create();

        $this->post(route('login.store'), ['username' => $user->username, 'password' => 'incorrecta']);

        $this->assertGuest();
        $this->assertSame(1, $user->fresh()->intentos_fallidos);
        $this->assertTrue(Activity::where('event', 'login_fallido')->exists());
    }

    public function test_se_bloquea_tras_varios_intentos_fallidos(): void
    {
        $user = User::factory()->create(['intentos_fallidos' => User::MAX_INTENTOS - 1]);

        $this->post(route('login.store'), ['username' => $user->username, 'password' => 'incorrecta']);

        $user->refresh();
        $this->assertTrue($user->estaBloqueado());
        $this->assertSame(0, $user->intentos_fallidos);

        // Ni con la contraseña correcta puede entrar mientras dure el bloqueo.
        RateLimiter::clear(md5('login'.implode('|', [$user->username, '127.0.0.1'])));
        $this->post(route('login.store'), ['username' => $user->username, 'password' => 'password'])
            ->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_el_ingreso_exitoso_reinicia_los_intentos(): void
    {
        $user = User::factory()->create(['intentos_fallidos' => 3]);

        $this->post(route('login.store'), ['username' => $user->username, 'password' => 'password']);

        $this->assertSame(0, $user->fresh()->intentos_fallidos);
    }

    public function test_una_cuenta_desactivada_no_puede_ingresar(): void
    {
        $user = User::factory()->inactivo()->create();

        $this->post(route('login.store'), ['username' => $user->username, 'password' => 'password'])
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_una_sesion_abierta_se_cierra_si_desactivan_la_cuenta(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $user->update(['activo' => false]);

        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_usuarios_con_2fa_van_al_desafio(): void
    {
        $this->skipUnlessFortifyHas(Features::twoFactorAuthentication());

        $user = User::factory()->withTwoFactor()->create();

        $response = $this->post(route('login'), ['username' => $user->username, 'password' => 'password']);

        $response->assertRedirect(route('two-factor.login'));
        $response->assertSessionHas('login.id', $user->id);
        $this->assertGuest();
    }

    public function test_el_usuario_puede_cerrar_sesion(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('logout'))->assertRedirect(route('home'));

        $this->assertGuest();
    }

    public function test_el_login_tiene_limite_de_frecuencia(): void
    {
        $user = User::factory()->create();

        RateLimiter::increment(md5('login'.implode('|', [$user->username, '127.0.0.1'])), amount: 5);

        $this->post(route('login.store'), ['username' => $user->username, 'password' => 'incorrecta'])
            ->assertTooManyRequests();
    }
}
