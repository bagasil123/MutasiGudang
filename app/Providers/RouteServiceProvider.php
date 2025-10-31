<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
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
    public const HOME = '/home';

    public function boot(): void
    {
        $this->routes(function () {
            Route::middleware('web')
                ->group(base_path('routes/web.php'));

            $modules = ['MutasiGudang', 
                    'Retur', 
                    'Penjualan', 
                    'Akuntansi', 
                    'Pembelian'];

            foreach ($modules as $module) {
                $moduleRoutePath = base_path("routes/{$module}/{$module}.php");
                if (file_exists($moduleRoutePath)) {
                    Route::middleware('web')
                         ->group($moduleRoutePath);
                }
            }
            Route::middleware('web')
             ->group(base_path('routes/MutasiGudang/MutasiGudang.php'));
        });
    }
}