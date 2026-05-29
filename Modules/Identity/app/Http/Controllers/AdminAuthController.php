<?php

namespace Modules\Identity\app\Http\Controllers;

use AllowDynamicProperties;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Modules\Identity\app\Models\Admin;
use Modules\Identity\app\Repositories\AdminRepository;

#[AllowDynamicProperties]
class AdminAuthController extends Controller
{
    public function __construct(){
        $this->Repository = new AdminRepository();
    }
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $admin = $this->Repository->find($request->username);

        if (! $admin || ! Hash::check($request->password, $admin->password)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $token = $admin->createToken('admin-token')->accessToken;

        return response()->json([
            'token' => $token,
            'admin' => $admin,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user('admin')->token()->revoke();

        return response()->json([
            'message' => 'Logged out'
        ]);
    }
}
