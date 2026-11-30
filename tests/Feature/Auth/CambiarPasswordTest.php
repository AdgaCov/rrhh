<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CambiarPasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_si_debe_cambiar_la_contrasena_se_lo_redirige(): void
    {
        $user = User::factory()->debeCambiarPassword()->create();

        $this->actingAs($user)->get(route('dashboard'))
            ->assertRedirect(route('password.cambiar'));

        $this->actingAs($user)->get(route('password.cambiar'))->assertOk();
    }

    public function test_cambia_la_contrasena_y_puede_continuar(): void
    {
        $user = User::factory()->debeCambiarPassword()->create();

        $this->actingAs($user)->put(route('password.cambiar.update'), [
            'current_password' => 'password',
            'password' => 'Nueva-Clave-2026',
            'password_confirmation' => 'Nueva-Clave-2026',
        ])->assertRedirect(route('dashboard', absolute: false));

        $user->refresh();
        $this->assertFalse($user->debe_cambiar_password);
        $this->assertTrue(Hash::check('Nueva-Clave-2026', $user->password));
        $this->actingAs($user)->get(route('dashboard'))->assertOk();
    }

    public function test_la_nueva_contrasena_debe_ser_distinta(): void
    {
        $user = User::factory()->debeCambiarPassword()->create();

        $this->actingAs($user)->put(route('password.cambiar.update'), [
            'current_password' => 'password',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasErrors('password');

        $this->assertTrue($user->fresh()->debe_cambiar_password);
    }
}
