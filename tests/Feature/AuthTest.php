<?php

namespace Tests\Feature;

use App\Models\Piloto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_with_username(): void
    {
        $user = User::factory()->create(['name' => 'sidney', 'password' => 'secreto123']);

        $this->post('/login', ['login' => 'sidney', 'password' => 'secreto123'])
            ->assertRedirect('/');

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_with_email(): void
    {
        $user = User::factory()->create(['email' => 'piloto@hotlaps.es', 'password' => 'secreto123']);

        $this->post('/login', ['login' => 'piloto@hotlaps.es', 'password' => 'secreto123'])
            ->assertRedirect('/');

        $this->assertAuthenticatedAs($user);
    }

    public function test_wrong_password_fails(): void
    {
        User::factory()->create(['name' => 'sidney', 'password' => 'secreto123']);

        $this->post('/login', ['login' => 'sidney', 'password' => 'mal'])
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_register_creates_user_and_logs_in(): void
    {
        $piloto = Piloto::factory()->create();

        $this->post('/registro', [
            'name' => 'nuevo_piloto',
            'email' => 'nuevo@hotlaps.es',
            'password' => 'secreto123',
            'password_confirmation' => 'secreto123',
            'piloto_id' => $piloto->id,
            'dorsal' => 7,
        ])->assertRedirect('/');

        $this->assertAuthenticated();
        $this->assertFalse(User::where('name', 'nuevo_piloto')->first()->es_admin);
    }

    public function test_register_cannot_set_admin(): void
    {
        $piloto = Piloto::factory()->create();

        $this->post('/registro', [
            'name' => 'listillo',
            'email' => 'listillo@hotlaps.es',
            'password' => 'secreto123',
            'password_confirmation' => 'secreto123',
            'piloto_id' => $piloto->id,
            'dorsal' => 7,
            'es_admin' => true,
        ]);

        $this->assertFalse(User::where('name', 'listillo')->first()->es_admin);
    }

    public function test_logout(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/logout')
            ->assertRedirect('/login');

        $this->assertGuest();
    }
}
