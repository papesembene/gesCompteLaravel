<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Compte>
 */
class CompteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => $this->faker->uuid(),
            'client_id' => Customer::factory(),
            'numero_compte' => 'CPT' . $this->faker->unique()->regexify('[A-Z0-9]{8}'),
            'type' => $this->faker->randomElement(['cheque', 'epargne']),
            'statut' => $this->faker->randomElement(['actif', 'inactif', 'bloque']),
            'solde' => $this->faker->randomFloat(2, 0, 1000000),
        
        ];
    }
}
