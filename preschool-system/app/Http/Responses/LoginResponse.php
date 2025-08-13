<?php
// app/Http/Responses/LoginResponse.php
namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        $user = auth()->user();

        if ($user->esAdministrador()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->esDocente()) {
            return redirect()->route('docente.dashboard');
        } elseif ($user->esSecretaria()) {
            return redirect()->route('secretaria.dashboard');
        } elseif ($user->esRepresentante()) {
            return redirect()->route('representante.dashboard');
        }

        return redirect()->route('dashboard');
    }
}
