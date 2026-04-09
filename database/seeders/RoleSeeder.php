<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['name' => 'admin',
                'description' => "Gestisce l'intero sistema, inclusi utenti, prodotti e configurazioni globali."],

        
            ['name' => 'user',
                'description' => "Può navigare, acquistare prodotti e gestire il proprio profilo."],

            ['name' => 'revisor',
                'description' => "Controlla e approva contenuti prima della pubblicazione, moderando recensioni e prodotti."],
        ];

        foreach ($roles as $role) {
            \App\Models\Role::create($role);
        }
    }
}
