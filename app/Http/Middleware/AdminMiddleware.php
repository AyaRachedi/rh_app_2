<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Vérifie si connecté ET si admin
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            
            // Pas admin → redirige vers dashboard avec message
            return redirect()->route('dashboard')
                   ->with('error', 'Accès refusé — Admins seulement !');
        }

        // Est admin → laisse passer
        return $next($request);
    }
}