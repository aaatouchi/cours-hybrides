<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventDatabaseWritesMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! env('API_WRITES_ENABLED', false) && ! $request->isMethodSafe()) {
            return response()->json([
                'message' => 'Mode demo actif: aucune donnee n est enregistree dans la base de donnees.',
            ], 403);
        }

        return $next($request);
    }
}
