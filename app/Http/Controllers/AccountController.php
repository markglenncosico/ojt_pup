<?php
namespace App\Http\Controllers;
use App\Http\Requests\StaffAccountRequest;
use App\Models\{User,SupervisorProfile,CoordinatorProfile};
use Illuminate\Support\Facades\DB;

class AccountController extends Controller {
    public function store(StaffAccountRequest $r) {   // the route is limited to the superadmin role
        $d = $r->validated();
        DB::transaction(function () use ($d) {
            $u = User::create(['name'=>$d['name'],'email'=>$d['email'],'password'=>$d['password'],'role'=>$d['role']]);
            if ($d['role'] === 'supervisor') SupervisorProfile::create(['user_id'=>$u->id,'company_id'=>$d['company_id'],'position'=>$d['position'],'contact_no'=>$d['contact_no']]);
            else CoordinatorProfile::create(['user_id'=>$u->id,'employee_no'=>$d['employee_no'],'department'=>$d['department']]);
        });
        return back()->with('ok', ucfirst($d['role']).' account created for '.$d['email'].'.');
    }
}
