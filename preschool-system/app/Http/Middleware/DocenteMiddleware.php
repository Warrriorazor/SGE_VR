<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DocenteMiddleware {
    public function handle(Request $request, Closure $next) {
        if (!auth()->check() || !auth()->user()->esDocente()) {
            abort(403, 'Acceso denegado. Solo docentes.');
        }
        return $next($request);
    }
}
