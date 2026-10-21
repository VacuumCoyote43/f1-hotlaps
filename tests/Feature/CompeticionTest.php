<?php

namespace Tests\Feature;

use App\Models\Circuito;
use App\Models\Competicion;
use App\Models\User;
use App\Models\Vuelta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class CompeticionTest extends TestCase
{
    use RefreshDatabase;

    private function datos(array $extra = []): array
    {
        return [
            'nombre' => 'Liga de prueba',
            'descripcion' => null,
            'publica' => true,
            'tandas' => 2,
            'intentos' => 3,
            'intentos_libres' => 2,
            'max_participantes' => 10,
            'puntos' => [25, 18, 15],
            'participar' => true,
            ...$extra,
        ];
    }

    public function test_create_competition_and_join_as_driver(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/competiciones', $this->datos())->assertRedirect();

        $competicion = Competicion::first();
        $this->assertSame($user->id, $competicion->user_id);
        $this->assertSame([25, 18, 15], $competicion->puntos);
        $this->assertTrue($competicion->tieneParticipante($user));
    }

    public function test_validation_errors(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/competiciones', $this->datos(['nombre' => '', 'tandas' => 0, 'puntos' => []]))
            ->assertSessionHasErrors(['nombre', 'tandas', 'puntos']);
    }

    public function test_only_owner_can_edit(): void
    {
        $competicion = Competicion::factory()->create();
        $otro = User::factory()->create();

        $this->actingAs($otro)->get("/competiciones/{$competicion->id}/edit")->assertForbidden();
        $this->actingAs($otro)->put("/competiciones/{$competicion->id}", $this->datos())->assertForbidden();
        $this->actingAs($competicion->user)->put("/competiciones/{$competicion->id}", $this->datos(['nombre' => 'Renombrada']))->assertRedirect();

        $this->assertSame('Renombrada', $competicion->fresh()->nombre);
    }

    public function test_private_competition_is_hidden_from_outsiders(): void
    {
        $competicion = Competicion::factory()->privada()->create();

        $this->actingAs(User::factory()->create())
            ->get("/competiciones/{$competicion->id}")
            ->assertForbidden();

        $this->actingAs($competicion->user)
            ->get("/competiciones/{$competicion->id}")
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Competiciones/Show')->where('permisos.editar', true));
    }

    public function test_join_and_leave_public_competition(): void
    {
        $competicion = Competicion::factory()->create();
        $user = User::factory()->create();

        $this->actingAs($user)->post("/competiciones/{$competicion->id}/unirse")->assertRedirect();
        $this->assertTrue($competicion->tieneParticipante($user));

        $this->actingAs($user)->post("/competiciones/{$competicion->id}/unirse")->assertForbidden();

        $this->actingAs($user)->delete("/competiciones/{$competicion->id}/abandonar")->assertRedirect();
        $this->assertFalse($competicion->tieneParticipante($user));
    }

    public function test_admin_already_participating_is_not_offered_to_join(): void
    {
        $admin = User::factory()->admin()->create();
        $competicion = Competicion::factory()->create();
        $competicion->participantes()->attach($admin->id);

        $this->actingAs($admin)->get("/competiciones/{$competicion->id}")
            ->assertInertia(fn (Assert $page) => $page->where('permisos.unirse', false)->where('permisos.editar', true));
    }

    public function test_cannot_join_full_or_private_competition(): void
    {
        $llena = Competicion::factory()->create(['max_participantes' => 2]);
        $llena->participantes()->attach(User::factory(2)->create()->pluck('id'));
        $privada = Competicion::factory()->privada()->create();
        $user = User::factory()->create();

        $this->actingAs($user)->post("/competiciones/{$llena->id}/unirse")->assertForbidden();
        $this->actingAs($user)->post("/competiciones/{$privada->id}/unirse")->assertForbidden();
    }

    public function test_cannot_lower_max_below_current_participants(): void
    {
        $competicion = Competicion::factory()->create();
        $competicion->participantes()->attach(User::factory(3)->create()->pluck('id'));

        $this->actingAs($competicion->user)
            ->put("/competiciones/{$competicion->id}", $this->datos(['max_participantes' => 2]))
            ->assertSessionHasErrors('max_participantes');
    }

    public function test_delete_competition_removes_everything(): void
    {
        $circuito = Circuito::factory()->create();
        $competicion = $circuito->competicion;
        $piloto = User::factory()->create();
        $competicion->participantes()->attach($piloto->id);
        Vuelta::factory()->create(['circuito_id' => $circuito->id, 'user_id' => $piloto->id]);

        $this->actingAs($competicion->user)->delete("/competiciones/{$competicion->id}")->assertRedirect('/competiciones');

        $this->assertDatabaseCount('competiciones', 0);
        $this->assertDatabaseCount('circuitos', 0);
        $this->assertDatabaseCount('vueltas', 0);
        $this->assertDatabaseCount('competiciones_has_users', 0);
    }

    public function test_organizer_manages_calendar(): void
    {
        $competicion = Competicion::factory()->create();
        $owner = $competicion->user;

        $this->actingAs($owner)->post("/competiciones/{$competicion->id}/circuitos", ['nombre' => 'Monza', 'pais' => 'Italia', 'codigo' => 'IT'])->assertRedirect();
        $this->actingAs($owner)->post("/competiciones/{$competicion->id}/circuitos", ['nombre' => 'Spa', 'pais' => 'Bélgica', 'codigo' => 'be'])->assertRedirect();

        [$monza, $spa] = $competicion->circuitos()->get();
        $this->assertSame('it', $monza->codigo);
        $this->assertSame([1, 2], [$monza->orden, $spa->orden]);

        $this->actingAs($owner)->put("/competiciones/{$competicion->id}/circuitos/orden", ['ids' => [$spa->id, $monza->id]]);
        $this->assertSame(['Spa', 'Monza'], $competicion->circuitos()->pluck('nombre')->all());

        $this->actingAs(User::factory()->create())
            ->post("/competiciones/{$competicion->id}/circuitos", ['nombre' => 'X', 'pais' => 'Y'])
            ->assertForbidden();
    }

    public function test_dashboard_and_index_render(): void
    {
        $competicion = Competicion::factory()->create();

        $this->actingAs($competicion->user)->get('/')
            ->assertInertia(fn (Assert $page) => $page->component('Dashboard')->has('misCompeticiones', 1));

        $this->actingAs($competicion->user)->get('/competiciones?filtro=mias')
            ->assertInertia(fn (Assert $page) => $page->component('Competiciones/Index')->has('competiciones', 1));
    }
}
