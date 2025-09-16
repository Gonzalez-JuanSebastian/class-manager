<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        // Para rutas API y GraphQL, no redirigir, solo devolver error 401
        if ($request->expectsJson() || $request->is('api/*') || $request->is('graphql')) {
            return null;
        }
        
        return route('login');
    }
}