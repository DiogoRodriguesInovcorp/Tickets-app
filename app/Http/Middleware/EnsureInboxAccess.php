<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureInboxAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $inbox = $request->route('inbox');

        if (! $inbox) {
            return $next($request);
        }

        $user = $request->user();

        if ($user->role === 'operator' || $user->role === 'admin') {
            return $next($request);
        }

        $hasAccess = $inbox->users()
            ->where('users.id', $user->id)
            ->exists();
        
        if (! $hasAccess) {
            abort(403, 'Não tens acesso a esta inbox.');
        }

        return $next($request);
    }
}
