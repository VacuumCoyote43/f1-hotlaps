<?php

namespace Database\Factories;

use App\Models\Competicion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Circuito>
 */
class CircuitoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $circuito = $this->faker->randomElement(config('circuitos'));

        return [
            ...$circuito,
            'competicion_id' => Competicion::factory(),
            'orden' => 1,
            'fecha' => null,
            'finalizado' => false,
        ];
    }

    public function finalizado(): static
    {
        return $this->state(fn () => ['finalizado' => true]);
    }
}
