<?php

// app/Http/Controllers/Auth/AuthController.php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller {

    public function redirectAfterLogin() {
        $user = Auth::user();

        if ($user->esAdministrador()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->esDocente()) {
            return redirect()->route('docente.dashboard');
        } elseif ($user->esSecretaria()) {
            return redirect()->route('secretaria.dashboard');
        } elseif ($user->esRepresentante()) {
            return redirect()->route('representante.dashboard');
        }

        return redirect()->route('dashboard'); // Fallback
    }
}
