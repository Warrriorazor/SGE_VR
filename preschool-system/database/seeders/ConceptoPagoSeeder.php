<?php

// database/seeders/ConceptoPagoSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ConceptoPago;

class ConceptoPagoSeeder extends Seeder {
    public function run() {
        $conceptos = [
            ['nombre' => 'Matrícula', 'monto' => 150.00, 'periodicidad' => 'Unico'],
            ['nombre' => 'Mensualidad', 'monto' => 120.00, 'periodicidad' => 'Mensual'],
            ['nombre' => 'Actividades', 'monto' => 50.00, 'periodicidad' => 'Anual']
        ];

        foreach ($conceptos as $concepto) {
            ConceptoPago::create($concepto);
        }
    }
}
