<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectOnSessionTimeout
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
    */
    public function handle(Request $request, Closure $next)
    {
        // Permitir rotas públicas (login)
        if ($request->is('perfil/mae/login') || $request->is('perfil/pai/login')) {
            return $next($request);
        }

        // Verifica se está em rota da mãe
        if ($request->is('perfil/mae/*')) {
            if (auth('mae')->guest()) {
                return redirect()->route('perfil.mae.login');
            }
        }

        // Verifica se está em rota do pai
        if ($request->is('perfil/pai/*')) {
            if (auth('pai')->guest()) {
                return redirect()->route('perfil.pai.login');
            }
        }

        return $next($request);
    }


}
