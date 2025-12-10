<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to your application's "home" route.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/dashboard';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        $this->routes(function () {
            // **A MUDANÇA ESTÁ AQUI**
            // Carrega as rotas de autenticação (login, etc.) com o prefixo /api
            // mas usando o grupo de middleware 'web', que tem sessões.
            Route::middleware('web')
                ->prefix('api')
                ->group(base_path('routes/auth.php'));

            // Carrega as outras rotas da API com o middleware 'api' (stateless)
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            // Carrega as rotas normais da web
            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }
}
