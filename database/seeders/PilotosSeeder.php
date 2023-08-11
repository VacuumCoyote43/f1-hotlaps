<?php

namespace Database\Seeders;

use App\Models\Piloto;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PilotosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Piloto::factory()->create([
            'nombre' => 'Max Verstappen',
            'src' => '/img/f1_src/max.avif',
        ]);

        Piloto::factory()->create([
            'nombre' => 'Sergio Pérez',
            'src' => '/img/f1_src/checo.avif',
        ]);

        Piloto::factory()->create([
            'nombre' => 'Lewis Hamilton',
            'src' => '/img/f1_src/hamilton.avif',
        ]);

        Piloto::factory()->create([
            'nombre' => 'George Russell',
            'src' => '/img/f1_src/russell.avif',
        ]);

        Piloto::factory()->create([
            'nombre' => 'Fernando Alonso',
            'src' => '/img/f1_src/alonso.avif',
        ]);

        Piloto::factory()->create([
            'nombre' => 'Lance Stroll',
            'src' => '/img/f1_src/stroll.avif',
        ]);

        Piloto::factory()->create([
            'nombre' => 'Carlos Sainz',
            'src' => '/img/f1_src/carlos.avif',
        ]);

        Piloto::factory()->create([
            'nombre' => 'Charles Leclerc',
            'src' => '/img/f1_src/leclerc.avif',
        ]);

        Piloto::factory()->create([
            'nombre' => 'Esteban Ocon',
            'src' => '/img/f1_src/ocon.avif',
        ]);

        Piloto::factory()->create([
            'nombre' => 'Pierre Gasly',
            'src' => '/img/f1_src/gasly.avif',
        ]);

        Piloto::factory()->create([
            'nombre' => 'Yuki Tsunoda',
            'src' => '/img/f1_src/yuki.avif',
        ]);

        Piloto::factory()->create([
            'nombre' => 'Daniel Ricciardo',
            'src' => '/img/f1_src/ricciardo.avif',
        ]);

        Piloto::factory()->create([
            'nombre' => 'Lando Norris',
            'src' => '/img/f1_src/lando.avif',
        ]);

        Piloto::factory()->create([
            'nombre' => 'Oscar Piastri',
            'src' => '/img/f1_src/piastri.avif',
        ]);

        Piloto::factory()->create([
            'nombre' => 'Alexander Albon',
            'src' => '/img/f1_src/albon.avif',
        ]);

        Piloto::factory()->create([
            'nombre' => 'Logan Sargeant',
            'src' => '/img/f1_src/sargeant.avif',
        ]);

        Piloto::factory()->create([
            'nombre' => 'Kevin Magnussen',
            'src' => '/img/f1_src/magnussen.avif',
        ]);

        Piloto::factory()->create([
            'nombre' => 'Nico Hulkenberg',
            'src' => '/img/f1_src/hulkenberg.avif',
        ]);

        Piloto::factory()->create([
            'nombre' => 'Guanyu Zhou',
            'src' => '/img/f1_src/zhou.avif',
        ]);

        Piloto::factory()->create([
            'nombre' => 'Valtteri Bottas',
            'src' => '/img/f1_src/bottas.avif',
        ]);
    }
}
