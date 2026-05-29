<?php

namespace Modules\Identity\app\Repositories;

use Modules\Identity\app\Models\Staff;

class StaffRepository
{

    public function create($request)
    {
        return Staff::create([
            'name' => $request['name'],
            'username' => $request['username'],
            'password' => bcrypt($request['password']),
        ]);
    }
    public function find($username)
    {
        return Staff::where('username' , $username)->first();
    }

}
