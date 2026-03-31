<?php

namespace Database\Seeders;

use App\Models\Produit;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['username' => 'commercial'],
            [
                'nom' => 'Dupont',
                'prenom' => 'Jean',
                'email' => 'commercial@safilait.test',
                'username' => 'commercial',
                'password' => bcrypt('password'),
                'role' => User::ROLE_COMMERCIAL,
            ]
        );

        User::query()->firstOrCreate(
            ['username' => 'logistique'],
            [
                'nom' => 'Martin',
                'prenom' => 'Marie',
                'email' => 'logistique@safilait.test',
                'username' => 'logistique',
                'password' => bcrypt('password'),
                'role' => User::ROLE_LOGISTIQUE,
            ]
        );

        $produits = [
            ['nom' => 'Lait 1L', 'prix_unitaire' => 800],
            ['nom' => 'Yaourt nature x4', 'prix_unitaire' => 600],
            ['nom' => 'Beurre 250g', 'prix_unitaire' => 1200],
            ['nom' => 'Fromage blanc 500g', 'prix_unitaire' => 950],
        ];

        foreach ($produits as $p) {
            Produit::query()->firstOrCreate(
                ['nom' => $p['nom']],
                ['prix_unitaire' => $p['prix_unitaire']]
            );
        }
    }
}
