<?php

use Illuminate\Support\Facades\Route;
use Modules\Tenancy\app\Http\NewTenantController;


Route::post('/tenant/register', [NewTenantController::class, 'register']);
