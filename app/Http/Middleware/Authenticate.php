<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo(Request $request): ?string
    {
        // **A CORREÇÃO FINAL:**
        // Se o pedido for uma chamada de API (que espera uma resposta JSON),
        // não retornamos um caminho para redirecionamento.
        // Em vez disso, retornamos nulo, o que faz com que o Laravel
        // lance uma AuthenticationException, que o nosso Handler.php
        // irá transformar numa resposta JSON 401.
        return $request->expectsJson() ? null : route('login');
    }
}
