<?php

namespace Tests\Feature;

use App\Models\Competicion;
use App\Models\Piloto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PerfilAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_update_ignores_admin_flag(): void
    {
        $user = User::factory()->create();
        $piloto = Piloto::factory()->create();

        $this->actingAs($user)->put('/perfil', [
            'name' => 'renombrado',
            'email' => 'nuevo@hotlaps.es',
            'dorsal' => 44,
            'piloto_id' => $piloto->id,
            'es_admin' => true,
        ])->assertSessionHasNoErrors();

        $user->refresh();
        $this->assertSame('renombrado', $user->name);
        $this->assertSame(44, $user->dorsal);
        $this->assertFalse($user->es_admin);
    }

    public function test_password_change_requires_current_password(): void
    {
        $user = User::factory()->create(['password' => 'antigua123']);

        $this->actingAs($user)->put('/perfil/password', [
            'current_password' => 'incorrecta',
            'password' => 'nueva12345',
            'password_confirmation' => 'nueva12345',
        ])->assertSessionHasErrors('current_password');

        $this->actingAs($user)->put('/perfil/password', [
            'current_password' => 'antigua123',
            'password' => 'nueva12345',
            'password_confirmation' => 'nueva12345',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('nueva12345', $user->fresh()->password));
    }

    public function test_admin_area_is_restricted(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/usuarios')->assertForbidden();
        $this->actingAs(User::factory()->admin()->create())->get('/admin/usuarios')->assertOk();
    }

    public function test_admin_creates_and_deletes_users(): void
    {
        $admin = User::factory()->admin()->create();
        $piloto = Piloto::factory()->create();

        $this->actingAs($admin)->post('/admin/usuarios', [
            'name' => 'invitado',
            'email' => 'invitado@hotlaps.es',
            'password' => 'secreto123',
            'dorsal' => 3,
            'piloto_id' => $piloto->id,
            'es_admin' => true,
        ])->assertSessionHasNoErrors();

        $nuevo = User::where('name', 'invitado')->first();
        $this->assertTrue($nuevo->es_admin);

        Competicion::factory()->create(['user_id' => $nuevo->id]);

        $this->actingAs($admin)->delete("/admin/usuarios/{$nuevo->id}")->assertRedirect();
        $this->assertDatabaseMissing('users', ['id' => $nuevo->id]);
        $this->assertDatabaseCount('competiciones', 0);
    }

    public function test_admin_cannot_delete_or_demote_self(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->delete("/admin/usuarios/{$admin->id}")->assertSessionHasErrors('user');
        $this->actingAs($admin)->put("/admin/usuarios/{$admin->id}", [
            'name' => $admin->name,
            'email' => $admin->email,
            'dorsal' => 1,
            'piloto_id' => $admin->piloto_id,
            'es_admin' => false,
        ])->assertSessionHasErrors('es_admin');
    }

    public function test_admin_can_edit_any_competition(): void
    {
        $competicion = Competicion::factory()->privada()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->get("/competiciones/{$competicion->id}/edit")
            ->assertOk();
    }
}
