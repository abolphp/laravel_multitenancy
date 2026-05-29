<?php

namespace Modules\Tenancy\app\Repositories;

use Modules\Tenancy\app\Models\Tenant;

class TenantRepository
{
    public function createTenant($request)
    {
        return Tenant::create([
            'name' => $request['name'],
            'database' => $request['database'],
        ]);
    }
}
