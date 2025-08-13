<?php

// database/seeders/NivelSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Niveles;

class NivelSeeder extends Seeder {
    public function run() {
        Niveles::create(['nombre' => 'Maternal', 'descripcion' => 'Nivel inicial', 'orden' => 1]);
        Niveles::create(['nombre' => 'Prekínder', 'descripcion' => 'Nivel previo a kínder', 'orden' => 2]);
        Niveles::create(['nombre' => 'Kínder', 'descripcion' => 'Nivel de kínder', 'orden' => 3]);

    }
}
