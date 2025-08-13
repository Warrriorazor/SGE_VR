<?php

// database/seeders/MatriculaSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Matricula;
use App\Models\Estudiante;
use App\Models\secciones;

class MatriculaSeeder extends Seeder {
    public function run() {
        Matricula::create([
            'estudiante_id' => Estudiante::first()->id,
            'seccion_id' => secciones::first()->id,
            'periodo_id' => 1, // Asumiendo que ya tienes un periodo creado
            'fecha' => '2023-01-01',
            'estado' => 'Activo'
        ]);
    }
}
