<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRoleLogistique
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user() || !$request->user()->isLogistique()) {
            abort(403, 'Accès réservé aux agents logistiques.');
        }

        return $next($request);
    }
}
