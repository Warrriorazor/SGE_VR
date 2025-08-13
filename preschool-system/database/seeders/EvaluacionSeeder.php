<?php

// database/seeders/EvaluacionSeeder.php
namespace Database\Seeders;

use App\Models\Evaluacion;
use Illuminate\Database\Seeder;

class EvaluacionSeeder extends Seeder {
    public function run() {
        Evaluacion::create([
            'estudiante_id' => 1,
            'seccion_id' => 1,
            'periodo_id' => 1,
            'area_id' => 1,
            'calificacion' => 'Satisfactorio',
            'observaciones' => 'Excelente progreso',
            'fecha_evaluacion' => '2023-10-15',
            'docente_id' => 1
        ]);
    }
}
