<?php

namespace Modules\Tenancy\app\Http;

use AllowDynamicProperties;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Modules\Tenancy\app\Repositories\TenantRepository;
use Modules\Tenancy\app\Services\TenantService;

#[AllowDynamicProperties]
class NewTenantController
{
    public function __construct()
    {
        $this->repository = new TenantRepository;
        $this->service = new TenantService;
    }
    public function register(Request $request)
    {
        $tenant = $this->repository->createTenant($request->all());

        $this->service->newTenantDatabase($tenant->database);

        $tenant->makeCurrent();

        Artisan::call('migrate', [
            '--database' => 'tenant',
            '--path' => 'database/migrations/tenants',
        ]);

        return response()->json($tenant);
    }

}
