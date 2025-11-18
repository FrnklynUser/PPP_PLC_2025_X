<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class AuditoriaMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Primero, procesamos la petición para poder obtener la respuesta
        $response = $next($request);

        // Solo registrar acciones de usuarios autenticados
        if (Auth::check()) {
            try {
                DB::table('system_logs')->insert([
                    'nivel' => 'INFO',
                    'origen' => 'AuditoriaMiddleware',
                    'mensaje' => 'Acción de usuario registrada',
                    'meta' => json_encode([
                        'user_id' => Auth::id(),
                        'user_email' => Auth::user()->email,
                        'url' => $request->fullUrl(),
                        'method' => $request->method(),
                        'ip_address' => $request->ip(),
                        'user_agent' => $request->userAgent(),
                        'status_code' => $response->getStatusCode(),
                    ]),
                    'created_at' => now(),
                ]);
            } catch (Throwable $e) {
                // Si falla el log, no detenemos la aplicación.
                // Opcionalmente, se podría loggear el error a un archivo.
                report($e);
            }
        }

        return $response;
    }
}