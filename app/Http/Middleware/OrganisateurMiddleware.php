<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrganisateurMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check() || !Auth::user()->isOrganisateur()) {
            abort(403, 'Accès réservé aux organisateurs.');
        }

        return $next($request);
    }
}
