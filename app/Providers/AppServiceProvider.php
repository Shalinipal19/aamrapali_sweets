<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Http\Middleware\Admin;
use App\Http\Middleware\User;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
     public function map()
    {
        $this->mapWebRoutes();
        $this->mapApiRoutes();
    }

    protected function mapWebRoutes()
    {
        Route::middleware('web')->namespace($this->namespace)->group(base_path('routes/web.php'));

        // Register custom middleware alias here
        Route::aliasMiddleware('admin', AdminAuthMiddleware::class);
        Route::aliasMiddleware('user', UserAuthMiddleware::class);  
    }

    protected function mapApiRoutes()
    {
        Route::prefix('api')
             ->middleware('api')
             ->namespace($this->namespace)
             ->group(base_path('routes/api.php'));
    }
    public function register(): void
    {
        foreach (glob(app_path('Helpers') . '/*.php') as $filename) {
            require_once $filename;
        } 
    }
}
