<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        // **A CORREÇÃO:**
        // Adicionamos esta linha para dizer ao Laravel para não verificar
        // o token CSRF em nenhuma rota que comece com /api/
        'api/*',
    ];
}
