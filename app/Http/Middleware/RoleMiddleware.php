<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $role): Response
    {
        $roles = explode('|', $role);

        if (!auth()->check()) {
            abort(403, 'Acceso no autorizado.');
        }
        
        $userRole = auth()->user()->role ?? null;
        
        // Debug log
        \Log::info('Middleware check - User: ' . auth()->user()->email . ', Role: ' . ($userRole ?? 'NULL') . ', Required: ' . $role);
        
        if (!in_array($userRole, $roles)) {
            abort(403, 'Acceso no autorizado. Tu rol actual es: ' . ($userRole ?? 'SIN ASIGNAR'));
        }

        return $next($request);
    }
}
