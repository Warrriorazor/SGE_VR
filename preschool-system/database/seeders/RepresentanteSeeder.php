<?php

// database/seeders/RepresentanteSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Representante;
use App\Models\Persona;

class RepresentanteSeeder extends Seeder {
    public function run() {
        Representante::create([
            'persona_id' => Persona::where('cedula', '1234567890')->first()->id,
            'ocupacion' => 'Ingeniero',
            'lugar_trabajo' => 'Empresa XYZ',
            'telefono_trabajo' => '1234567890'
        ]);
    }
}
