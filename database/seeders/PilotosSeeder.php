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
            'team' => 'red_bull',
            'dorsal' => 1,
        ]);

        Piloto::factory()->create([
            'nombre' => 'Sergio Pérez',
            'src' => '/img/f1_src/checo.avif',
            'team' => 'red_bull',
            'dorsal' => 11,
        ]);

        Piloto::factory()->create([
            'nombre' => 'Lewis Hamilton',
            'src' => '/img/f1_src/hamilton.avif',
            'team' => 'mercedes',
            'dorsal' => 44,
        ]);

        Piloto::factory()->create([
            'nombre' => 'George Russell',
            'src' => '/img/f1_src/russell.avif',
            'team' => 'mercedes',
            'dorsal' => 63,
        ]);

        Piloto::factory()->create([
            'nombre' => 'Fernando Alonso',
            'src' => '/img/f1_src/alonso.avif',
            'team' => 'aston_martin',
            'dorsal' => 14,
        ]);

        Piloto::factory()->create([
            'nombre' => 'Lance Stroll',
            'src' => '/img/f1_src/stroll.avif',
            'team' => 'aston_martin',
            'dorsal' => 18,
        ]);

        Piloto::factory()->create([
            'nombre' => 'Carlos Sainz',
            'src' => '/img/f1_src/carlos.avif',
            'team' => 'ferrari',
            'dorsal' => 55,
        ]);

        Piloto::factory()->create([
            'nombre' => 'Charles Leclerc',
            'src' => '/img/f1_src/leclerc.avif',
            'team' => 'ferrari',
            'dorsal' => 16,
        ]);

        Piloto::factory()->create([
            'nombre' => 'Esteban Ocon',
            'src' => '/img/f1_src/ocon.avif',
            'team' => 'alpine',
            'dorsal' => 31,
        ]);

        Piloto::factory()->create([
            'nombre' => 'Pierre Gasly',
            'src' => '/img/f1_src/gasly.avif',
            'team' => 'alpine',
            'dorsal' => 10,
        ]);

        Piloto::factory()->create([
            'nombre' => 'Yuki Tsunoda',
            'src' => '/img/f1_src/yuki.avif',
            'team' => 'alpha_tauri',
            'dorsal' => 22,
        ]);

        Piloto::factory()->create([
            'nombre' => 'Daniel Ricciardo',
            'src' => '/img/f1_src/ricciardo.avif',
            'team' => 'alpha_tauri',
            'dorsal' => 3,
        ]);

        Piloto::factory()->create([
            'nombre' => 'Lando Norris',
            'src' => '/img/f1_src/lando.avif',
            'team' => 'mclaren',
            'dorsal' => 4,
        ]);

        Piloto::factory()->create([
            'nombre' => 'Oscar Piastri',
            'src' => '/img/f1_src/piastri.avif',
            'team' => 'mclaren',
            'dorsal' => 81,
        ]);

        Piloto::factory()->create([
            'nombre' => 'Alexander Albon',
            'src' => '/img/f1_src/albon.avif',
            'team' => 'williams',
            'dorsal' => 23,
        ]);

        Piloto::factory()->create([
            'nombre' => 'Logan Sargeant',
            'src' => '/img/f1_src/sargeant.avif',
            'team' => 'williams',
            'dorsal' => 2,
        ]);

        Piloto::factory()->create([
            'nombre' => 'Kevin Magnussen',
            'src' => '/img/f1_src/magnussen.avif',
            'team' => 'haas',
            'dorsal' => 20,
        ]);

        Piloto::factory()->create([
            'nombre' => 'Nico Hulkenberg',
            'src' => '/img/f1_src/hulkenberg.avif',
            'team' => 'haas',
            'dorsal' => 27,
        ]);

        Piloto::factory()->create([
            'nombre' => 'Guanyu Zhou',
            'src' => '/img/f1_src/zhou.avif',
            'team' => 'alfa_romeo',
            'dorsal' => 47,
        ]);

        Piloto::factory()->create([
            'nombre' => 'Valtteri Bottas',
            'src' => '/img/f1_src/bottas.avif',
            'team' => 'alfa_romeo',
            'dorsal' => 77,
        ]);
    }
}
