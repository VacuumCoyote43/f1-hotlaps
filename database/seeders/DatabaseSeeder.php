<?php

namespace Database\Seeders;

use App\Models\Circuito;
use App\Models\Competicion;
use App\Models\User;
use App\Services\ResultadosService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            PilotosSeeder::class,
        ]);

        $sidney = User::factory()->create([
            'name' => 'sidney',
            'email' => 'sidancacar@gmail.com',
            'password' => 'admin',
            'es_admin' => true,
            'dorsal' => 95,
            'piloto_id' => 1,
        ]);

        $adrian = User::factory()->create([
            'name' => 'adrian',
            'email' => 'adrian@hotlaps.es',
            'password' => 'admin',
            'dorsal' => 33,
            'piloto_id' => 2,
        ]);

        $marcos = User::factory()->create([
            'name' => 'marcos',
            'email' => 'marcos@hotlaps.es',
            'password' => 'admin',
            'dorsal' => 14,
            'piloto_id' => 5,
        ]);

        $fabio = User::factory()->create([
            'name' => 'fabio',
            'email' => 'fabio@hotlaps.es',
            'password' => 'admin',
            'dorsal' => 55,
            'piloto_id' => 6,
        ]);

        $this->competicionDemo($sidney, [$sidney, $adrian, $marcos, $fabio]);

        Competicion::factory()->create([
            'nombre' => 'Copa Clásicos',
            'descripcion' => 'Circuitos históricos, una sola tanda y a fuego.',
            'user_id' => $adrian->id,
            'tandas' => 1,
            'intentos' => 5,
            'intentos_libres' => 3,
            'max_participantes' => 8,
        ])->participantes()->attach([$adrian->id, $marcos->id]);
    }

    /**
     * Temporada de ejemplo con dos circuitos terminados y uno en curso.
     */
    private function competicionDemo(User $organizador, array $pilotos): void
    {
        $competicion = Competicion::factory()->create([
            'nombre' => 'Hotlaps F1 2026',
            'descripcion' => 'Temporada principal del grupo. Tres tandas de tres intentos por circuito.',
            'user_id' => $organizador->id,
            'max_participantes' => 10,
        ]);
        $competicion->participantes()->attach(collect($pilotos)->pluck('id'));

        // [nombre, país, código, tiempo base en ms, estado]
        $calendario = [
            ['Albert Park', 'Australia', 'au', 78200, 'finalizado'],
            ['Suzuka', 'Japón', 'jp', 89600, 'finalizado'],
            ['Monza', 'Italia', 'it', 80400, 'en_curso'],
            ['Spa-Francorchamps', 'Bélgica', 'be', 104100, 'pendiente'],
            ['Silverstone', 'Reino Unido', 'gb', 87300, 'pendiente'],
        ];

        // Diferencia de ritmo de cada piloto respecto al tiempo base
        $ritmo = [0, 350, 600, 900];
        $servicio = app(ResultadosService::class);

        foreach ($calendario as $i => [$nombre, $pais, $codigo, $base, $estado]) {
            $circuito = Circuito::create([
                'competicion_id' => $competicion->id,
                'nombre' => $nombre,
                'pais' => $pais,
                'codigo' => $codigo,
                'orden' => $i + 1,
                'fecha' => now()->addWeeks($i - 2)->toDateString(),
                'finalizado' => false,
            ]);

            if ($estado === 'pendiente') {
                continue;
            }

            $tandas = $estado === 'finalizado' ? $competicion->tandas : 1;

            foreach ($pilotos as $p => $piloto) {
                foreach (range(0, $tandas) as $tanda) {
                    $intentos = $tanda === 0 ? 3 : $competicion->intentos;
                    foreach (range(1, $intentos) as $intento) {
                        $offtrack = random_int(1, 100) <= 12;
                        $dnf = ! $offtrack && random_int(1, 100) <= 4;
                        $circuito->vueltas()->create([
                            'user_id' => $piloto->id,
                            'competicion_id' => $competicion->id,
                            'tanda' => $tanda,
                            'vuelta' => $intento,
                            'tiempo' => $dnf ? null : $base + $ritmo[$p] + random_int(-450, 900) - $tanda * 120,
                            'dnf' => $dnf,
                            'offtrack' => $offtrack,
                        ]);
                    }
                }
            }

            $circuito->update(['finalizado' => $estado === 'finalizado']);
            $servicio->recalcular($circuito);
        }
    }
}
