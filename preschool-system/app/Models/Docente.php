<?php

// app/Models/Docente.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Docente extends Model {
    use HasFactory;

    protected $fillable = ['persona_id', 'especialidad', 'anos_experiencia'];

    // Relación 1:1 con Persona
    public function persona() {
        return $this->belongsTo(Persona::class);
    }

    // Relación 1:N con Secciones
    public function secciones() {
        return $this->hasMany(Secciones::class);
    }

    // Relación 1:N con Evaluaciones
    public function evaluaciones() {
        return $this->hasMany(Evaluacion::class);
    }
}
