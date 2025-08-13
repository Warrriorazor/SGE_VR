<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model {
    use HasFactory;

    protected $fillable = [
        'persona_id', 'fecha_ingreso', 'alergias',
        'condiciones_medicas', 'observaciones'
    ];

    protected $casts = [
        'fecha_ingreso' => 'date',
    ];

    // Relaciones
    public function persona() {
        return $this->belongsTo(Persona::class);
    }

    public function representantes() {
        return $this->belongsToMany(Representante::class, 'estudiante_representante')
                    ->withPivot('tipo_relacion');
    }

    public function matriculas() {
        return $this->hasMany(Matricula::class);
    }

    public function evaluaciones() {
        return $this->hasMany(Evaluacion::class);
    }

    public function pagos() {
        return $this->hasMany(Pago::class);
    }

}
