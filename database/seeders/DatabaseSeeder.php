<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed quality thresholds first
        $this->call(QualityThresholdSeeder::class);

        // Create an admin user
        User::factory()->create([
            'name' => 'Admin Manager',
            'email' => 'admin@colaimo.test',
            'password' => bcrypt('password'), // password
            'role' => 'admin',
        ]);

        // Create an employee user
        User::factory()->create([
            'name' => 'Mobile Employee',
            'email' => 'employee@colaimo.test',
            'password' => bcrypt('password'),
            'role' => 'employee',
        ]);

        // Create dummy fournisseurs
        $fournisseur1 = \App\Models\Fournisseur::create([
            'nom' => 'Ahmed Farm',
            'telephone' => '0600000001',
            'adresse' => 'Route Agricole 1',
        ]);

        $fournisseur2 = \App\Models\Fournisseur::create([
            'nom' => 'Brahim Dairy',
            'telephone' => '0600000002',
            'adresse' => 'Zone Rurale 5',
        ]);

        // Create dummy collectes
        \App\Models\Collecte::create([
            'fournisseur_id' => $fournisseur1->id,
            'quantite' => 150.5,
            'qualite' => 'Excellent',
            'date' => now()->toDateString(),
        ]);

        \App\Models\Collecte::create([
            'fournisseur_id' => $fournisseur2->id,
            'quantite' => 120.0,
            'qualite' => 'Good',
            'date' => now()->subDay()->toDateString(),
        ]);
    }
}
