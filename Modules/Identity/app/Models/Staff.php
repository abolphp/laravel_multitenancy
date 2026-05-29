<?php

namespace Modules\Identity\app\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Passport\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class Staff extends Authenticatable
{
    use HasApiTokens, HasRoles;

    protected $connection = 'tenant';
    protected $table = 'staff';

    protected $fillable = [
        'name',
        'email',
        'password',
        'username',
    ];

    protected $hidden = [
        'password',
    ];

    protected $guard_name = 'staff';
}
