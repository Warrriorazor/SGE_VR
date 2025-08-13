<?php

// app/Models/ConceptoPago.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConceptoPago extends Model {
    use HasFactory;

    protected $table = 'conceptos_pago';

    protected $fillable = [
        'nombre', 'descripcion', 'monto', 'periodicidad', 'activo'
    ];

    protected $casts = [
        'monto' => 'decimal:2',
        'activo' => 'boolean'
    ];

    public function pagos() {
        return $this->hasMany(Pago::class, 'concepto_id');
    }
}
