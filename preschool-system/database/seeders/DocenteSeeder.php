<?php

// database/seeders/DocenteSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Docente;
use App\Models\Persona;

class DocenteSeeder extends Seeder {
    public function run() {
        // Buscar personas con rol de docente
        $personaDocente = Persona::whereHas('usuario', function($query) {
            $query->whereHas('rol', function($subQuery) {
                $subQuery->where('nombre', 'Docente');
            });
        })->first();

        if ($personaDocente) {
            Docente::create([
                'persona_id' => $personaDocente->id,
                'especialidad' => 'Educación Preescolar',
                'anos_experiencia' => 5
            ]);
        }
    }
}
