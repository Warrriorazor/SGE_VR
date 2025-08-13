<?php

// database/seeders/PersonaSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Persona;
use App\Models\Usuario;

class PersonaSeeder extends Seeder {
    public function run() {
        Persona::create([
            'usuario_id' => Usuario::where('email', 'admin@example.com')->first()->id,
            'cedula' => '1234567890',
            'nombres' => 'Admin',
            'apellidos' => 'User ',
            'fecha_nacimiento' => '1990-01-01',
            'genero' => 'M',
            'direccion' => '123 Admin St',
            'telefono_principal' => '1234567890',
            'telefono_secundario' => '0987654321'
        ]);

        Persona::create([
            'usuario_id' => Usuario::where('email', 'docente@example.com')->first()->id,
            'cedula' => '0987654321',
            'nombres' => 'Docente',
            'apellidos' => 'Example',
            'fecha_nacimiento' => '1985-05-05',
            'genero' => 'F',
            'direccion' => '456 Docente Ave',
            'telefono_principal' => '2345678901',
            'telefono_secundario' => '9876543210'
        ]);
    }
}
