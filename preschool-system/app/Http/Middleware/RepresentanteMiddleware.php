<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RepresentanteMiddleware {
    public function handle(Request $request, Closure $next) {
        if (!auth()->check() || !auth()->user()->esRepresentante()) {
            abort(403, 'Acceso denegado. Solo representantes.');
        }
        return $next($request);
    }
}
