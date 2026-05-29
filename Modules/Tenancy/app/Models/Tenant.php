<?php

namespace Modules\Tenancy\app\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Multitenancy\Models\Tenant as TenantModel;
class Tenant extends TenantModel
{
    protected $connection = 'landlord';

    protected $fillable = [
        'name',
        'database_name',
        'database',
    ];

    public function configure()
    {
        config([
            'database.connections.tenant' => [
                'driver' => 'mysql',
                'host' => $this->host ?? env('TENANT_DB_HOST'),
                'port' => $this->port ?? env('TENANT_DB_PORT', 3306),
                'database' => $this->database_name,
                'username' => $this->username ?? env('TENANT_DB_USERNAME', 'root'),
                'password' => $this->password ?? env('TENANT_DB_PASSWORD', 'password'),
                'charset' => 'utf8mb4',
                'collation' => 'utf8mb4_unicode_ci',
                'prefix' => '',
            ],
        ]);

        config(['database.default' => 'tenant']);
    }

}
