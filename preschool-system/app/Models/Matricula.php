<?php
// app/Models/Matricula.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Matricula extends Model
{
    use HasFactory;

    protected $fillable = [
        'estudiante_id', 'seccion_id', 'periodo_id',
        'fecha_matricula', 'estado', 'observaciones'
    ];

    protected $casts = [
        'fecha' => 'date'
    ];

    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class);
    }

    public function seccion()
    {
        return $this->belongsTo(Secciones::class, 'seccion_id');
    }

    public function periodo()
    {
        return $this->belongsTo(Periodo::class);
    }
}
