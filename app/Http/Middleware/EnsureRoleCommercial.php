<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRoleCommercial
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user() || !$request->user()->isCommercial()) {
            abort(403, 'Accès réservé aux agents commerciaux.');
        }

        return $next($request);
    }
}
