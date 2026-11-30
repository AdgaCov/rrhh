<?php

namespace Tests\Feature\Settings;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ProfileUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_perfil_muestra_los_datos_del_empleado(): void
    {
        $user = User::factory()->conEmpleado()->create();

        $this->actingAs($user)->get(route('profile.edit'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('settings/Profile')
                ->where('empleado.nombre_completo', $user->empleado->nombre_completo));
    }

    public function test_el_nombre_viene_del_empleado(): void
    {
        $user = User::factory()->conEmpleado()->create();

        $this->assertSame($user->empleado->nombre_completo, $user->name);
    }

    public function test_el_usuario_puede_actualizar_su_email(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->patch(route('profile.update'), ['email' => 'nuevo@ejemplo.com'])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('profile.edit'));

        $this->assertSame('nuevo@ejemplo.com', $user->fresh()->email);
    }

    public function test_el_email_es_opcional(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->patch(route('profile.update'), ['email' => ''])
            ->assertSessionHasNoErrors();

        $this->assertNull($user->fresh()->email);
    }

    public function test_el_usuario_no_puede_cambiar_su_username(): void
    {
        $user = User::factory()->create(['username' => 'original']);

        $this->actingAs($user)->patch(route('profile.update'), ['username' => 'otro', 'email' => null]);

        $this->assertSame('original', $user->fresh()->username);
    }
}
