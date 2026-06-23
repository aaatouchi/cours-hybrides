<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ContextScopeMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Point d'extension RBAC: filtrage ville/etablissement selon l'utilisateur connecte.
        return $next($request);
    }
}

