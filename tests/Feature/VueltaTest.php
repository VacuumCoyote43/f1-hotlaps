<?php

namespace Tests\Feature;

use App\Models\Circuito;
use App\Models\Competicion;
use App\Models\Resultado;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class VueltaTest extends TestCase
{
    use RefreshDatabase;

    private Competicion $competicion;

    private Circuito $circuito;

    private User $organizador;

    private User $ana;

    private User $bea;

    protected function setUp(): void
    {
        parent::setUp();

        $this->organizador = User::factory()->create();
        $this->competicion = Competicion::factory()->create([
            'user_id' => $this->organizador->id,
            'tandas' => 2,
            'intentos' => 2,
            'intentos_libres' => 1,
            'puntos' => [25, 18, 15],
        ]);
        $this->circuito = Circuito::factory()->create(['competicion_id' => $this->competicion->id]);
        $this->ana = User::factory()->create();
        $this->bea = User::factory()->create();
        $this->competicion->participantes()->attach([$this->organizador->id, $this->ana->id, $this->bea->id]);
    }

    private function url(string $sufijo = ''): string
    {
        return "/competiciones/{$this->competicion->id}/circuitos/{$this->circuito->id}/vueltas{$sufijo}";
    }

    private function registrar(User $como, User $piloto, int $tanda, ?int $tiempo, array $extra = [])
    {
        return $this->actingAs($como)->post($this->url(), [
            'user_id' => $piloto->id,
            'tanda' => $tanda,
            'tiempo' => $tiempo,
            'dnf' => false,
            'offtrack' => false,
            ...$extra,
        ]);
    }

    public function test_best_valid_lap_sets_position_and_points(): void
    {
        $this->registrar($this->ana, $this->ana, 1, 80500);
        $this->registrar($this->ana, $this->ana, 2, 80100);
        $this->registrar($this->bea, $this->bea, 1, 79000, ['offtrack' => true]); // no cuenta
        $this->registrar($this->bea, $this->bea, 1, 80300);
        $this->registrar($this->bea, $this->bea, 0, 70000); // libres: no cuenta

        $resultados = Resultado::orderBy('posicion')->get();

        $this->assertSame([$this->ana->id, $this->bea->id], $resultados->pluck('user_id')->all());
        $this->assertSame([80100, 80300], $resultados->pluck('tiempo')->all());
        $this->assertSame([25, 18], $resultados->pluck('puntos')->all());

        $this->assertSame(25, collect($this->competicion->clasificacion())->firstWhere('user.id', $this->ana->id)['puntos']);
    }

    public function test_attempt_limit_per_session(): void
    {
        $this->registrar($this->ana, $this->ana, 1, 80000)->assertSessionHasNoErrors();
        $this->registrar($this->ana, $this->ana, 1, 80000)->assertSessionHasNoErrors();
        $this->registrar($this->ana, $this->ana, 1, 80000)->assertSessionHasErrors('tanda');

        $this->registrar($this->ana, $this->ana, 0, 80000)->assertSessionHasNoErrors();
        $this->registrar($this->ana, $this->ana, 0, 80000)->assertSessionHasErrors('tanda');
    }

    public function test_session_must_exist(): void
    {
        $this->registrar($this->ana, $this->ana, 3, 80000)->assertSessionHasErrors('tanda');
    }

    public function test_driver_cannot_register_for_others_but_organizer_can(): void
    {
        $this->registrar($this->ana, $this->bea, 1, 80000)->assertForbidden();
        $this->registrar($this->organizador, $this->bea, 1, 80000)->assertSessionHasNoErrors();

        $this->assertDatabaseHas('vueltas', ['user_id' => $this->bea->id, 'tiempo' => 80000]);
    }

    public function test_outsider_cannot_register(): void
    {
        $extranjero = User::factory()->create();

        $this->registrar($extranjero, $extranjero, 1, 80000)->assertForbidden();
    }

    public function test_admin_registers_for_participants_only(): void
    {
        $admin = User::factory()->admin()->create();
        $extranjero = User::factory()->create();

        $this->registrar($admin, $this->ana, 1, 80000)->assertSessionHasNoErrors();
        $this->registrar($admin, $extranjero, 1, 80000)->assertForbidden();
    }

    public function test_dnf_needs_no_time_and_normal_lap_does(): void
    {
        $this->registrar($this->ana, $this->ana, 1, null, ['dnf' => true])->assertSessionHasNoErrors();
        $this->registrar($this->ana, $this->ana, 1, null)->assertSessionHasErrors('tiempo');

        $this->assertDatabaseHas('vueltas', ['user_id' => $this->ana->id, 'dnf' => true, 'tiempo' => null]);
        $this->assertDatabaseCount('resultados', 0);
    }

    public function test_finalized_circuit_rejects_laps(): void
    {
        $this->actingAs($this->organizador)->post("/competiciones/{$this->competicion->id}/circuitos/{$this->circuito->id}/finalizar");
        $this->assertTrue($this->circuito->fresh()->finalizado);

        $this->registrar($this->ana, $this->ana, 1, 80000)->assertSessionHasErrors('circuito');
    }

    public function test_edit_and_delete_lap_recalculates(): void
    {
        $this->registrar($this->ana, $this->ana, 1, 81000);
        $this->registrar($this->ana, $this->ana, 1, 82000);
        $this->registrar($this->bea, $this->bea, 1, 80000);
        [$primera, $segunda] = $this->ana->vueltas()->orderBy('vuelta')->get();

        $this->actingAs($this->ana)->put($this->url("/{$primera->id}"), ['tiempo' => 79000, 'dnf' => false, 'offtrack' => false]);
        $this->assertSame($this->ana->id, Resultado::where('posicion', 1)->value('user_id'));

        $this->actingAs($this->bea)->put($this->url("/{$primera->id}"), ['tiempo' => 99000])->assertForbidden();

        $this->actingAs($this->ana)->delete($this->url("/{$primera->id}"));
        $this->assertSame(1, $segunda->fresh()->vuelta);
        $this->assertSame($this->bea->id, Resultado::where('posicion', 1)->value('user_id'));
    }

    public function test_changing_points_system_recalculates_results(): void
    {
        $this->registrar($this->ana, $this->ana, 1, 80000);

        $this->actingAs($this->organizador)->put("/competiciones/{$this->competicion->id}", [
            ...$this->competicion->only(['nombre', 'publica', 'tandas', 'intentos', 'intentos_libres', 'max_participantes']),
            'puntos' => [10, 5],
        ])->assertRedirect();

        $this->assertSame(10, Resultado::where('user_id', $this->ana->id)->value('puntos'));
    }

    public function test_circuit_page_shows_leaderboard_with_gaps(): void
    {
        $this->registrar($this->ana, $this->ana, 1, 80000);
        $this->registrar($this->bea, $this->bea, 1, 80250);

        $this->actingAs($this->ana)
            ->get("/competiciones/{$this->competicion->id}/circuitos/{$this->circuito->id}")
            ->assertInertia(fn (Assert $page) => $page
                ->component('Circuitos/Show')
                ->where('clasificacion.0.user.id', $this->ana->id)
                ->where('clasificacion.1.gap', 250)
                ->has('sinTiempo', 1));
    }

    public function test_removing_participant_deletes_laps_and_results(): void
    {
        $this->registrar($this->ana, $this->ana, 1, 80000);
        $this->registrar($this->bea, $this->bea, 1, 81000);

        $this->actingAs($this->organizador)
            ->delete("/competiciones/{$this->competicion->id}/participantes/{$this->ana->id}")
            ->assertRedirect();

        $this->assertDatabaseMissing('vueltas', ['user_id' => $this->ana->id]);
        $this->assertSame($this->bea->id, Resultado::where('posicion', 1)->value('user_id'));
    }
}
