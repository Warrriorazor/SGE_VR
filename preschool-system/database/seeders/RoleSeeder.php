<?php

// database/seeders/RoleSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder {
    public function run() {
        Role::create(['nombre' => 'Administrador', 'descripcion' => 'Acceso total al sistema']);
        Role::create(['nombre' => 'Docente', 'descripcion' => 'Gestiona estudiantes y evaluaciones']);
        Role::create(['nombre' => 'Secretaría', 'descripcion' => 'Manejo administrativo']);
        Role::create(['nombre' => 'Representante', 'descripcion' => 'Padre o tutor de estudiantes']);
    }
}

