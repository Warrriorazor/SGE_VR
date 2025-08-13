<?php

// database/seeders/PagoSeeder.php
namespace Database\Seeders;

use App\Models\Pago;
use Illuminate\Database\Seeder;

class PagoSeeder extends Seeder {
    public function run() {
        Pago::create([
            'estudiante_id' => 1,
            'concepto_id' => 1,
            'monto' => 150.00,
            'fecha_pago' => '2023-09-05',
            'metodo_pago' => 'Efectivo',
            'referencia' => 'PAGO-001',
            'estado' => 'Completado',
            'observaciones' => 'Pago de matrícula inicial'
        ]);
    }
}
