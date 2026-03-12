<?php
// app/Http/Middleware/AdminMiddleware.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Vérifier si l'utilisateur est connecté avec le guard member
        if (!Auth::guard('member')->check()) {
            return redirect()->route('login')
                ->with('error', 'Vous devez être connecté pour accéder à cette page.');
        }

        /** @var \App\Models\Member $member */
        $member = Auth::guard('member')->user();
        
        // Vérifier si la méthode isAdmin existe, sinon vérifier le rôle directement
        if (method_exists($member, 'isAdmin')) {
            if (!$member->isAdmin()) {
                abort(403, 'Accès non autorisé. Vous devez être administrateur.');
            }
        } else {
            // Fallback: vérifier directement la propriété role
            if (!isset($member->role) || $member->role !== 'admin') {
                abort(403, 'Accès non autorisé. Vous devez être administrateur.');
            }
        }

        return $next($request);
    }
   
}
