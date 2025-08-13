<?php

// database/seeders/DatabaseSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder {
    public function run() {
        $this->call([
            RoleSeeder::class,
            UsuarioSeeder::class,
            PersonaSeeder::class,
            DocenteSeeder::class,
            RepresentanteSeeder::class,
            EstudianteSeeder::class,
            NivelSeeder::class,
            SeccionSeeder::class,
            PeriodoSeeder::class,
            AreaDesarrolloSeeder::class,
            MatriculaSeeder::class,
            ConceptoPagoSeeder::class,
            EvaluacionSeeder::class,
            PagoSeeder::class
        ]);
    }
}
