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
        // Evita redirecionamento em loop para rotas públicas (como a de login)
        if ($request->is('perfil/mae/login') || 
            $request->is('perfil/pai/login') || 
            $request->is('perfil/coordenador/login') ||
            $request->is('perfil/professor/login'))
            {
            return $next($request);
        }

        // Redireciona mães deslogadas tentando acessar áreas protegidas
        if ($request->is('perfil/mae/*') && auth('mae')->guest()) {
            return redirect()->route('perfil.mae.login');
        }

        // Redireciona pais deslogados tentando acessar áreas protegidas
        if ($request->is('perfil/pai/*') && auth('pai')->guest()) {
            return redirect()->route('perfil.pai.login');
        }

        //redirecionar coordenadores deslogados tentando acessar áreas protegidas
        if($request->is('perfil/coordenador/*') && auth('coordenador')->guest()) {
            return redirect()->route('perfil.coordenador.login');
        }

        //redirecionar professores deslogados tentenado acessar áreas protegidas
        if($request->is('perfil/professor/*') && auth('professor')->guest()) {
            return redirect()->route('perfil.professor.login');
        }

        return $next($request);
    }

}
