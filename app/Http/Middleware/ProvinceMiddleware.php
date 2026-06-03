<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ProvinceMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        // Direção Geral vê tudo
        if ($user->hasRole('direcao_geral')) {
            return $next($request);
        }

        // Utilizadores provinciais só vêem a sua província
        if ($user->province_id && $request->route('province')) {
            $routeProvince = $request->route('province');
            $provinceId = is_object($routeProvince)
                ? $routeProvince->id
                : $routeProvince;

            if ((int) $user->province_id !== (int) $provinceId) {
                abort(403, 'Acesso restrito à sua província.');
            }
        }

        return $next($request);
    }
}
