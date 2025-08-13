<?php

// app/Models/User.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable {
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'usuarios'; // Usar nuestra tabla personalizada

    protected $fillable = [
        'rol_id', 'email', 'password', 'activo'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    // Relaciones
    public function rol() {
        return $this->belongsTo(Role::class);
    }

    public function persona() {
        return $this->hasOne(Persona::class, 'usuario_id');
    }

    // Métodos de verificación de roles
    public function esAdministrador() {
        return $this->rol->nombre === 'Administrador';
    }

    public function esDocente() {
        return $this->rol->nombre === 'Docente';
    }

    public function esSecretaria() {
        return $this->rol->nombre === 'Secretaría';
    }

    public function esRepresentante() {
        return $this->rol->nombre === 'Representante';
    }

    public function tieneRol($rol) {
        return $this->rol->nombre === $rol;
    }
}
