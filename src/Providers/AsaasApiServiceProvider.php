<?php

namespace Webkul\AsaasApi\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class AsaasApiServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap services.
     */
    public function boot()
    {
        // Carregar rotas apenas se estivermos no contexto web/api
        if (app()->routesAreCached()) {
            return;
        }

        $this->loadRoutes();
        $this->loadMigrations();
        $this->publishAssets();
    }

    /**
     * Load package routes.
     */
    protected function loadRoutes()
    {
        Route::group([
            'prefix'     => 'api/asaas',
            'middleware' => ['api'],
            'namespace'  => 'Webkul\AsaasApi\Http\Controllers',
        ], function () {
            $this->loadRoutesFrom(__DIR__ . '/../Routes/api.php');
        });
    }

    /**
     * Load package migrations.
     */
    protected function loadMigrations()
    {
        $this->loadMigrationsFrom(__DIR__ . '/../Database/Migrations');
    }

    /**
     * Publish package assets.
     */
    protected function publishAssets()
    {
        // Publicar configurações
        $this->publishes([
            __DIR__ . '/../Config/paymentmethods.php' => config_path('payment_methods.php'),
        ], 'asaas-config');

        // Publicar migrações
        $this->publishes([
            __DIR__ . '/../Database/Migrations/' => database_path('migrations'),
        ], 'asaas-migrations');
    }
}
