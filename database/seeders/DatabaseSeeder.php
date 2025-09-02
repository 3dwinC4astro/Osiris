<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Llamamos al seeder de Parametricas
        $this->call(ParametricasSeeder::class);
        $this->call(RolesSeeder::class);
    }
}
