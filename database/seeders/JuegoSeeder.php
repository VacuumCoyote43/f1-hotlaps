<?php

namespace Database\Seeders;

use App\Models\Juego;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JuegoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $juegos =[
            'Assetto Corsa',
            'Assetto Corsa Competizione',
            'Automobilista',
            'Automobilista 2',
            'DiRT Rally',
            'DiRT Rally 2.0',
            'DiRT 4',
            'DiRT 5',
            'F1 2010',
            'F1 2011',
            'F1 2012',
            'F1 2013',
            'F1 2014',
            'F1 2015',
            'F1 2016',
            'F1 2017',
            'F1 2018',
            'F1 2019',
            'F1 2020',
            'F1 2021',
            'F1 22',
            'F1 23',
            'iRacing',
            'KartKraft',
            'Live for Speed',
            'Project CARS',
            'Project CARS 2',
            'Forza Motorsport 7',
            'Forza Horizon 4',
            'Forza Horizon 5',
            'RaceRoom Racing Experience',
            'rFactor',
            'rFactor 2',
            'Gran Turismo 7',
            'Gran Turismo Sport',
        ];

        foreach ($juegos as $juego) {
            Juego::factory()->create([
                'nombre' => $juego,
                'slug' => \Illuminate\Support\Str::slug($juego)
            ]);
        }
    }
}
