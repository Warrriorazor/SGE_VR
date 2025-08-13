<?php

// app/Models/Evaluacion.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evaluacion extends Model {
    use HasFactory;

    protected $table = 'evaluaciones';

    protected $fillable = [
        'estudiante_id', 'seccion_id', 'periodo_id', 'area_id',
        'calificacion', 'observaciones', 'fecha_evaluacion', 'docente_id'
    ];

    protected $casts = [
        'fecha_evaluacion' => 'date'
    ];

    // Relaciones
    public function estudiante() {
        return $this->belongsTo(Estudiante::class);
    }

    public function secciones() {
        return $this->belongsTo(Secciones::class);
    }

    public function periodo() {
        return $this->belongsTo(Periodo::class);
    }

    public function area() {
        return $this->belongsTo(AreaDesarrollo::class, 'area_id');
    }

    public function docente() {
        return $this->belongsTo(Docente::class);
    }
}
