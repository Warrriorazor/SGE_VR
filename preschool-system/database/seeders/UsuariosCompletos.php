<?php
// database/seeders/UsuariosCompletos.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Usuario;
use App\Models\Persona;
use App\Models\Representante;

class UsuariosCompletos extends Seeder
{
    public function run()
    {
        // Usuario Secretaría
        $secretariaUser = Usuario::create([
            'rol_id' => Role::where('nombre', 'Secretaría')->first()->id,
            'email' => 'secretaria@example.com',
            'password' => bcrypt('password'),
            'activo' => true
        ]);

        Persona::create([
            'usuario_id' => $secretariaUser->id,
            'cedula' => '1111111111',
            'nombres' => 'María',
            'apellidos' => 'González',
            'fecha_nacimiento' => '1988-03-15',
            'genero' => 'F',
            'direccion' => '123 Calle Secretaría',
            'telefono_principal' => '1111111111'
        ]);

        // Usuario Representante
        $representanteUser = Usuario::create([
            'rol_id' => Role::where('nombre', 'Representante')->first()->id,
            'email' => 'representante@example.com',
            'password' => bcrypt('password'),
            'activo' => true
        ]);

        $personaRepresentante = Persona::create([
            'usuario_id' => $representanteUser->id,
            'cedula' => '2222222222',
            'nombres' => 'Carlos',
            'apellidos' => 'Rodríguez',
            'fecha_nacimiento' => '1985-07-20',
            'genero' => 'M',
            'direccion' => '456 Avenida Representante',
            'telefono_principal' => '2222222222'
        ]);

        // Crear Representante asociado
        Representante::create([
            'persona_id' => $personaRepresentante->id,
            'ocupacion' => 'Ingeniero',
            'lugar_trabajo' => 'Empresa ABC',
            'telefono_trabajo' => '2222222223'
        ]);
    }
}
