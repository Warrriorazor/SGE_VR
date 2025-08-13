<?php

// database/seeders/PeriodoSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Periodo;

class PeriodoSeeder extends Seeder {
    public function run() {
        Periodo::create([
            'nombre' => '2023-2024',
            'fecha_inicio' => '2023-09-01',
            'fecha_fin' => '2024-06-30',
            'activo' => true
        ]);

        Periodo::create([
            'nombre' => '2024-2025',
            'fecha_inicio' => '2024-09-01',
            'fecha_fin' => '2025-06-30',
            'activo' => false
        ]);
    }
}
