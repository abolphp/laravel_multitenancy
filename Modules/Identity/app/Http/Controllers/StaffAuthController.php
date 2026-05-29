<?php

namespace Modules\Identity\app\Http\Controllers;

use AllowDynamicProperties;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Modules\Identity\app\Models\Admin;
use Modules\Identity\app\Models\Staff;
use Modules\Identity\app\Repositories\StaffRepository;

#[AllowDynamicProperties]
class StaffAuthController extends Controller
{
    public function __construct()
    {
        $this->Repository = new StaffRepository();
    }
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $staff= $this->Repository->find($request->username);

        if (! $staff || ! Hash::check($request->password, $staff->password)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $token = $staff->createToken('staff-token')->accessToken;

        return response()->json([
            'token' => $token,
            'staff' => $staff,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user('staff')->token()->revoke();

        return response()->json([
            'message' => 'Logged out'
        ]);
    }
}
