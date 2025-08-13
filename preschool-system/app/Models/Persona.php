<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Persona extends Model {
    use HasFactory;

    protected $fillable = [
        'usuario_id', 'cedula', 'nombres', 'apellidos',
        'fecha_nacimiento', 'genero', 'direccion', 'telefonos'
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
    ];

    // Relaciones
    public function usuario() {
        return $this->belongsTo(Usuario::class);
    }

    public function estudiante() {
        return $this->hasOne(Estudiante::class);
    }

    public function representante() {
        return $this->hasOne(Representante::class);
    }

    public function docente() {
        return $this->hasOne(Docente::class);
    }

}
