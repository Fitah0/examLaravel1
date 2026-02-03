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
    // On crée l'utilisateur manuellement pour éviter les colonnes supprimées dans la Factory
    \App\Models\User::updateOrCreate(
        ['email' => 'admin@garage.com'],
        [
            'nom' => 'Administrateur',
            'password' => bcrypt('password'),
        ]
    );

    // On ajoute nos interventions de base pour le catalogue
    $interventions = [
        ['nom' => 'Changement Pneus', 'prix' => 150000, 'duree_secondes' => 1800],
        ['nom' => 'Révision Freins', 'prix' => 85000, 'duree_secondes' => 2400],
        ['nom' => 'Vidange Huile', 'prix' => 60000, 'duree_secondes' => 1200],
    ];

    foreach ($interventions as $item) {
        \App\Models\Intervention::updateOrCreate(['nom' => $item['nom']], $item);
    }
}
}
