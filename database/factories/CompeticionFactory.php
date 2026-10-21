<?php

namespace Database\Factories;

use App\Models\User;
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
        return [
            'nombre' => $this->faker->randomElement([
                'Liga Hotlaps', 'Copa Sprint', 'Trofeo Pole Position', 'Gran Premio de Invierno',
                'Campeonato Clásico', 'Desafío Time Attack', 'Copa de Constructores',
            ]).' '.$this->faker->unique()->numberBetween(2024, 2099),
            'descripcion' => $this->faker->optional()->sentence(),
            'publica' => true,
            'user_id' => User::factory(),
            'tandas' => 3,
            'intentos' => 3,
            'intentos_libres' => 5,
            'puntos' => [25, 18, 15, 12, 10, 8, 6, 4, 2, 1],
            'max_participantes' => 20,
        ];
    }

    public function privada(): static
    {
        return $this->state(fn () => ['publica' => false]);
    }
}
