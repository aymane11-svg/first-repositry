<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\QualityThreshold;

class QualityThresholdSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        QualityThreshold::create([
            'name' => 'Premium',
            'description' => 'Premium quality standards for high-end dairy products',
            'is_active' => true,
            'temperature_min' => 2.0,
            'temperature_max' => 6.0,
            'acidite_min' => 6.4,
            'acidite_max' => 6.8,
            'bacteries_max' => 10000,
            'matiere_grasse_min' => 3.5,
            'proteines_min' => 3.0,
            'lactose_min' => 4.5,
        ]);

        QualityThreshold::create([
            'name' => 'Standard',
            'description' => 'Standard quality standards for regular dairy products',
            'is_active' => true,
            'temperature_min' => 2.0,
            'temperature_max' => 7.0,
            'acidite_min' => 6.2,
            'acidite_max' => 7.0,
            'bacteries_max' => 50000,
            'matiere_grasse_min' => 3.0,
            'proteines_min' => 2.8,
            'lactose_min' => 4.3,
        ]);

        QualityThreshold::create([
            'name' => 'Organic',
            'description' => 'Special standards for organic milk certification',
            'is_active' => true,
            'temperature_min' => 2.0,
            'temperature_max' => 6.0,
            'acidite_min' => 6.4,
            'acidite_max' => 6.8,
            'bacteries_max' => 10000,
            'matiere_grasse_min' => 3.2,
            'proteines_min' => 2.9,
            'lactose_min' => 4.4,
        ]);

        QualityThreshold::create([
            'name' => 'Basic',
            'description' => 'Minimum acceptable quality standards',
            'is_active' => false,
            'temperature_min' => 2.0,
            'temperature_max' => 8.0,
            'acidite_min' => 6.0,
            'acidite_max' => 7.2,
            'bacteries_max' => 100000,
            'matiere_grasse_min' => 2.8,
            'proteines_min' => 2.5,
            'lactose_min' => 4.0,
        ]);
    }
}
