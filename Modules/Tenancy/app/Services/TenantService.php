<?php

namespace Modules\Tenancy\app\Services;

use Illuminate\Support\Facades\DB;

class TenantService
{
    public function newTenantDatabase($datbase)
    {
        return DB::statement("CREATE DATABASE {$datbase}");
    }
}
