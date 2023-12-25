<?php

namespace Database\Seeders;

use App\Models\Vehiculo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VehiculoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vehiculos = [
            'Formula Hybrid 2023',
            'Formula Hybrid 2022',
            'Formula Hybrid 2021',
            'Ferrari 499P',
            'Ferrari 488 GTE',
            'Ferrari 488 GT3',
            'Ferrari 488 GT3 Evo',
            'Ferrari 488 Challenge',

            'McLaren 720S GT3',
            'McLaren 720S GT3X',
            'McLaren 570S GT4',
            'McLaren 650S GT3',

            'Porsche 911 GT3 Cup',
            'Porsche 911 GT3 R',
            'Porsche 911 RSR',
            'Porsche 911 RSR GTE',
            'Porsche 911 GT3 R 2021',

        ];

        foreach ($vehiculos as $vehiculo) {
            Vehiculo::factory()->create([
                'modelo' => $vehiculo
            ]);
        }
    }
}
