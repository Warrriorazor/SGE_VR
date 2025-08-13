<?php

 // database/seeders/SeccionSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\secciones;
use App\Models\Niveles;
use App\Models\Docente;

class SeccionSeeder extends Seeder {
    public function run() {
        secciones::create([
            'nivel_id' => Niveles::where('nombre', 'Kínder')->first()->id,
            'docente_id' => Docente::first()->id,
            'nombre' => 'Kínder A',
            'capacidad' => 20
        ]);
    }
}
