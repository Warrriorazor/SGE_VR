<?php

// database/seeders/UsuarioSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Usuario;
use App\Models\Role;

class UsuarioSeeder extends Seeder {
    public function run() {
        Usuario::create([
            'rol_id' => Role::where('nombre', 'Administrador')->first()->id,
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'activo' => true
        ]);

        Usuario::create([
            'rol_id' => Role::where('nombre', 'Docente')->first()->id,
            'email' => 'docente@example.com',
            'password' => bcrypt('password'),
            'activo' => true
        ]);
    }
}
