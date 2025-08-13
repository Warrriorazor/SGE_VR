<?php

// database/seeders/EstudianteSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Estudiante;
use App\Models\Persona;

class EstudianteSeeder extends Seeder {
    public function run() {
        Estudiante::create([
            'persona_id' => Persona::where('cedula', '1234567890')->first()->id,
            'fecha_ingreso' => '2023-01-01',
            'alergias' => 'Ninguna',
            'condiciones_medicas' => 'Ninguna',
            'observaciones' => 'Estudiante destacado'
        ]);
    }
}
