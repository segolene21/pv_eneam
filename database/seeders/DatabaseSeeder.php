<?php

namespace Database\Seeders;

use App\Models\Filiere;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Filiere::firstOrCreate(['code' => 'IG'], ['nom' => 'Informatique de Gestion']);
        Filiere::firstOrCreate(['code' => 'PLAN'], ['nom' => 'Planification']);

        User::updateOrCreate(['email' => 'admin@pv.test'], [
            'name' => 'Administrateur',
            'password' => 'password',
            'role' => 'admin',
            'filiere_code' => null,
            'must_change_password' => false,
        ]);

        User::updateOrCreate(['email' => 'chef.ig@pv.test'], [
            'name' => 'Chef IG',
            'password' => 'password',
            'role' => 'chef_departement',
            'filiere_code' => 'IG',
            'must_change_password' => true,
        ]);

        // Pas de PV fictifs : les PV sont ajoutés via la page de dépôt.
    }
}