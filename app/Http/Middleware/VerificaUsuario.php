<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class VerificaUsuario
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        //verificar si el usuario no tiene una sesion activa
        if(!Auth::check()) {
            return redirect()->route('registro')
            ->with('error' , 'Se debe registrar e iniciar sesion');
        }    

        //Final del middleware
        return $next($request);
    }
}
