<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory; // Asegúrate de que esta línea esté presente

class Usuario extends Authenticatable {
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'rol_id', 'email', 'password', 'activo'
    ];

    protected $hidden = ['password'];

    // Relaciones
    public function rol() {
        return $this->belongsTo(Role::class);
    }

    public function persona() {
        return $this->hasOne(Persona::class);
    }
}
