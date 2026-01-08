<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // 1. On vérifie si l'utilisateur est connecté (sécurité doublon)
        if (!$request->user()) {
            return redirect()->route('home');
        }

        // 2. On utilise votre méthode hasRole() créée précédemment
        // Si l'utilisateur n'a pas le rôle demandé, on bloque.
        if (!$request->user()->hasRole($role)) {
            // Renvoie une erreur 403 (Forbidden)
            abort(403, 'Vous n\'avez pas les droits pour accéder à cette page.');
        }

        return $next($request);
    }
}