<?php

namespace Database\Seeders;

use App\Models\Vuelta;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VueltasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pilotos = [23,24,25,26];
        $tandas = [1,2,3,4];
        $intentos = [1,2,3];
        $libres = [1];
        $circuitos = [1,2,3,4,5];

        foreach ($pilotos as $piloto) {
            foreach ($tandas as $tanda) {
                foreach ($intentos as $intento) {
                    foreach ($circuitos as $circuito) {
                        Vuelta::factory()->create([
                            'user_id' => $piloto,
                            'competicion_id' => 1,
                            'circuito_id' => $circuito,
                            'tanda' => $tanda,
                            'vuelta' => $intento,
                            'tiempo' => '',
                            'dnf' => 0,
                            'offtrack' => 0,
                            'es_libre' => 0,
                        ]);
                    }
                }
            }
            foreach ($libres as $libre) {
                foreach ($circuitos as $circuito) {
                    Vuelta::factory()->create([
                        'user_id' => $piloto,
                        'competicion_id' => 1,
                        'circuito_id' => $circuito,
                        'tanda' => $libre,
                        'vuelta' => $libre,
                        'tiempo' => '',
                        'dnf' => 0,
                        'offtrack' => 0,
                        'es_libre' => 1,
                    ]);
                }
            }
        }
    }
}
