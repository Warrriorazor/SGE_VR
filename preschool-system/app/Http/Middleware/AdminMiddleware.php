<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware {
    public function handle(Request $request, Closure $next) {
        if (!auth()->check() || !auth()->user()->esAdministrador()) {
            abort(403, 'Acceso denegado. Solo administradores.');
        }
        return $next($request);
    }
}
