<?php

namespace Modules\Identity\app\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Passport\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class Admin extends Authenticatable
{
    use HasApiTokens , HasRoles;

    protected $fillable = [
        'name',
        'password',
        'username',
    ];

    protected $hidden = [
        'password',
    ];

    protected string $guard_name = 'admin';

}
