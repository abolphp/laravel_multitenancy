<?php

namespace Modules\Identity\app\Repositories;

use Modules\Identity\app\Models\Admin;

class AdminRepository
{
    public function create($request){
        return Admin::create([
            'name' => $request['name'],
            'username' => $request['username'],
            'password' => bcrypt($request['password']),
        ]);
    }
    public function find($username){
        return Admin::where('username', $username)->first();
    }
}
