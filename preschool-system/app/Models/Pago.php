<?php

// app/Models/Pago.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pago extends Model {
    use HasFactory;

    protected $fillable = [
        'estudiante_id', 'concepto_id', 'monto', 'fecha_pago',
        'metodo_pago', 'referencia', 'estado', 'observaciones'
    ];

    protected $casts = [
        'monto' => 'decimal:2',
        'fecha_pago' => 'date'
    ];

    // Relaciones
    public function estudiante() {
        return $this->belongsTo(Estudiante::class);
    }

    public function concepto() {
        return $this->belongsTo(ConceptoPago::class, 'concepto_id');
    }
}
