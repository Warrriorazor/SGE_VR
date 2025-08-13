<?php

// app/Models/Periodo.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Periodo extends Model {
    use HasFactory;

    protected $fillable = [
        'nombre', 'fecha_inicio', 'fecha_fin', 'activo'
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'activo' => 'boolean'
    ];

    // Relaciones
    public function matriculas() {
        return $this->hasMany(Matricula::class);
    }

    public function evaluaciones() {
        return $this->hasMany(Evaluacion::class);
    }

    public function secciones() {
        return $this->hasMany(Secciones::class, 'periodo_activo_id');
    }
}
