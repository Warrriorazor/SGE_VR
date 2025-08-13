<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Representante extends Model {
    use HasFactory;

    protected $fillable = [
        'persona_id', 'ocupacion', 'lugar_trabajo',
        'telefono_trabajo'
    ];

    // Relaciones
    public function persona() {
        return $this->belongsTo(Persona::class);
    }

    public function estudiantes() {
        return $this->belongsToMany(Estudiante::class, 'estudiante_representante')
                    ->withPivot('tipo_relacion');
    }
}
