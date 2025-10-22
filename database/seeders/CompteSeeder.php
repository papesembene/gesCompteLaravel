<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class CompteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        // Créer des comptes pour les clients existants
        $clients = Customer::all();

        if ($clients->isEmpty()) {
            // Si aucun client n'existe, créer d'abord des clients
            $clients = Customer::factory(5)->create();
        }

        // Créer plusieurs comptes par client avec des données réalistes
        foreach ($clients as $client) {
            // Compte courant (toujours actif)
            \App\Models\Compte::factory()->create([
                'client_id' => $client->id,
                'type' => 'courant',
                'statut' => 'actif',
                'solde' => $faker->randomFloat(2, 1000, 50000),
            ]);

            // Compte épargne (optionnel)
            if ($faker->boolean(70)) { // 70% de chance d'avoir un compte épargne
                \App\Models\Compte::factory()->create([
                    'client_id' => $client->id,
                    'type' => 'epargne',
                    'statut' => $faker->randomElement(['actif', 'inactif']),
                    'solde' => $faker->randomFloat(2, 500, 100000),
                ]);
            }

            // Compte investissement (rare)
            if ($faker->boolean(30)) { // 30% de chance d'avoir un compte investissement
                \App\Models\Compte::factory()->create([
                    'client_id' => $client->id,
                    'type' => 'investissement',
                    'statut' => $faker->randomElement(['actif', 'bloque']),
                    'solde' => $faker->randomFloat(2, 10000, 500000),
                ]);
            }
        }

        // Créer quelques comptes supplémentaires avec des statuts variés
        \App\Models\Compte::factory(10)->create([
            'statut' => 'inactif',
        ]);

        \App\Models\Compte::factory(5)->create([
            'statut' => 'bloque',
        ]);
    }
}
