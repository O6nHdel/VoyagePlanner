<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TripSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Création du voyage principal
        $trip = \App\Models\Trip::create([
            'destination' => 'Paris, France',
            'start_date' => '2025-07-15',
            'end_date' => '2025-07-22',
            'budget' => 3000,
        ]);

        // Ajout des dépenses associées (on utilise les catégories de ta maquette)
        $trip->expenses()->createMany([
            ['label' => 'Vol Air France', 'category' => 'flight', 'amount' => 250],
            ['label' => 'Hôtel Tour Eiffel', 'category' => 'accommodation', 'amount' => 1400],
            ['label' => 'Dîner Croisière', 'category' => 'activity', 'amount' => 84],
        ]);
    }
}
