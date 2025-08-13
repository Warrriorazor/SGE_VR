<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Secciones extends Model
{
    use HasFactory;

    protected $fillable = [
        'nivel_id', 'docente_id', 'nombre', 'capacidad', 'periodo_activo_id'
    ];

    // ⭐ AGREGAR ESTAS RELACIONES ⭐
    public function nivel()
    {
        return $this->belongsTo(Niveles::class, 'nivel_id');
    }

    public function docente()
    {
        return $this->belongsTo(Docente::class, 'docente_id');
    }

    public function matriculas()
    {
        return $this->hasMany(Matricula::class, 'seccion_id');
    }

    public function evaluaciones()
    {
        return $this->hasMany(Evaluacion::class, 'seccion_id');
    }

    public function periodoActivo()
    {
        return $this->belongsTo(Periodo::class, 'periodo_activo_id');
    }
}
