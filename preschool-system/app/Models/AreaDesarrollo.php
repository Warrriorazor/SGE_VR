<?php

// app/Models/AreaDesarrollo.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AreaDesarrollo extends Model {
    use HasFactory;

    protected $table = 'areas_desarrollo';

    protected $fillable = ['nombre', 'descripcion'];

    public function evaluaciones() {
        return $this->hasMany(Evaluacion::class, 'area_id');
    }
}
