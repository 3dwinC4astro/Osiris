<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Crear roles
        Role::create(['name' => 'docente']);
        Role::create(['name' => 'director']);
        Role::create(['name' => 'administrador']);
        Role::create(['name' => 'mercadeo']);
    }
}
