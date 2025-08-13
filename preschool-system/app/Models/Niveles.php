<?php
// app/Models/Niveles.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Niveles extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'descripcion', 'orden'];

    public function secciones()
    {
        return $this->hasMany(Secciones::class, 'nivel_id');
    }
}
