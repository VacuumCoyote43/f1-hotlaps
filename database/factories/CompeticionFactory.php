<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Competicion>
 */
class CompeticionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        //crea un array con nombres de campeonatos de carreras
        $nombres = [
            'Campeonato de España de Velocidad',
            'Campeonato de España de Resistencia',
            'Campeonato de España de Superbikes',
            'Campeonato de España de Supermotard',
            'Campeonato de España de Velocidad Clásicas',
            'Campeonato de España de Velocidad Femenino',
            'Campeonato de España de Velocidad Junior',
            'Campeonato de España de Velocidad Open',
            'Campeonato de España de Velocidad PreMoto3',
            'Campeonato de España de Velocidad Superstock 600',
            'Campeonato de España de Velocidad Superstock 1000',
            'Campeonato de España de Velocidad Supersport 300',
            'Campeonato de España de Velocidad Supersport 600'
        ];

        $puntos = [
            1 => 25,
            2 => 20,
            3 => 16,
            4 => 13,
            5 => 11,
            6 => 10,
            7 => 9,
            8 => 8,
            9 => 7,
            10 => 6,
            11 => 5,
            12 => 4,
            13 => 3,
            14 => 2,
            15 => 1,
            16 => 0,
            17 => 0,
            18 => 0,
            19 => 0,
            20 => 0,
        ];

        $puntos = json_encode($puntos);

        return [
            'nombre' => $this->faker->unique()->randomElement($nombres),
            'publica' => $this->faker->boolean(),
            'user_id' => 1,
            'tandas' => $this->faker->numberBetween(1, 10),
            'intentos' => $this->faker->numberBetween(1, 10),
            'intentos_libres' => $this->faker->numberBetween(1, 10),
            'puntos' => $puntos,
            'participantes' => $this->faker->numberBetween(1, 10),
        ];
    }
}
