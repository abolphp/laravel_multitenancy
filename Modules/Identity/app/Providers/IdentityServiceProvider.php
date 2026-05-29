<?php

namespace Modules\Identity\app\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider as ServiceProvider;
class IdentityServiceProvider extends ServiceProvider
{

    public function register(){
        Route::middleware('api')->prefix('api')->name('api.')->group(__DIR__.'/../../routes/api.php');
    }
    public function boot(){
        $this->loadMigrationsFrom(__DIR__.'/../../database/Migrations');
        $this->loadRoutesFrom(__DIR__.'/../../routes/api.php');
    }
}
