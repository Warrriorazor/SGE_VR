<?php

// database/seeders/AreaDesarrolloSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AreaDesarrollo;

class AreaDesarrolloSeeder extends Seeder {
    public function run() {
        $areas = [
            ['nombre' => 'Motricidad fina', 'descripcion' => 'Desarrollo de habilidades manuales'],
            ['nombre' => 'Lenguaje', 'descripcion' => 'Expresión verbal y comprensión'],
            ['nombre' => 'Socialización', 'descripcion' => 'Interacción con pares'],
            ['nombre' => 'Arte', 'descripcion' => 'Expresión artística']
        ];

        foreach ($areas as $area) {
            AreaDesarrollo::create($area);
        }
    }
}
