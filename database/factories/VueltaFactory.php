<?php

namespace Database\Factories;

use App\Models\Circuito;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Vuelta>
 */
class VueltaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'circuito_id' => Circuito::factory(),
            'competicion_id' => fn (array $attrs) => Circuito::find($attrs['circuito_id'])->competicion_id,
            'tanda' => 1,
            'vuelta' => 1,
            'tiempo' => $this->faker->numberBetween(75000, 95000),
            'dnf' => false,
            'offtrack' => false,
        ];
    }
}
