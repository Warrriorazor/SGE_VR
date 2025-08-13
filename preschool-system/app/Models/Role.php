<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model {
    use HasFactory;

    protected $fillable = ['nombre', 'descripcion'];

    // Relación 1:N con Usuario
    public function usuarios() {
        return $this->hasMany(Usuario::class);
    }
}
