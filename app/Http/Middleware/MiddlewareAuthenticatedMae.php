<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class MiddlewareAuthenticatedMae
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        //verifica se o usuário autenticado é mãe
        if(Auth::guard('mae')->check()) {
            return redirect()->route('perfil.mae.index', ['mae' => Auth::guard('mae')->id()]);
        }
        
        return $next($request);
    }
}
