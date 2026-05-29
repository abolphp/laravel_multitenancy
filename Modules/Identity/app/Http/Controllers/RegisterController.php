<?php

namespace Modules\Identity\app\Http\Controllers;

use AllowDynamicProperties;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Identity\app\Models\Admin;
use Modules\Identity\app\Models\Staff;
use Modules\Identity\app\Repositories\AdminRepository;
use Modules\Identity\app\Repositories\StaffRepository;

#[AllowDynamicProperties]
class RegisterController extends Controller
{
    public function __construct()
    {
        $this->AdminRepo = new AdminRepository();
        $this->StaffRepo = new StaffRepository();
    }
    public function index(Request $request){

        if($request['guard'] == 'admin'){
            $this->AdminRepo->create($request);
            return "success";
        }
        if ($request['guard'] == 'staff'){
            $this->StaffRepo->create($request);
            return "success";
        }
    }
}
