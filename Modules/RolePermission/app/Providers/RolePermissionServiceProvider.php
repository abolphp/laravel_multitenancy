<?php

namespace Modules\RolePermission\app\Providers;
use Illuminate\Support\ServiceProvider;
class RolePermissionServiceProvider extends ServiceProvider
{
    public function register(){

    }

    public function boot(){
        $this->loadRoutesFrom(__DIR__.'/../../routes/api.php');
        $this->loadMigrationsFrom(__DIR__.'/../../database/migrations');
    }

}
