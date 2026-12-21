<?php
namespace App\Http\Controllers;
use App\Http\Requests\RegisterRequest;
use App\Models\{User,Trainee,Company,SupervisorProfile};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth,DB};

class AuthController extends Controller {
    public function showLogin() { return view('auth.login'); }
    public function showRegister() {
        $sups = SupervisorProfile::with('user:id,name')->get()->groupBy('company_id')
            ->map(fn($g) => $g->map(fn($s) => ['id'=>$s->user_id,'name'=>$s->user->name])->values());
        return view('auth.register', ['companies'=>Company::orderBy('name')->get(['id','name']), 'sups'=>$sups]);
    }
    public function login(Request $r) {
        $c = $r->validate(['role'=>'required|in:student,supervisor,coordinator','email'=>'required|email','password'=>'required']);
        // The Superadmin is recognised by the email itself, so the login form has no Superadmin tab.
        if (User::where('email', $c['email'])->where('role', 'superadmin')->exists()) $c['role'] = 'superadmin';
        if (Auth::attempt($c, $r->boolean('remember'))) {   // role must match the chosen login type
            $r->session()->regenerate();
            return redirect()->route('dashboard');
        }
        return back()->withErrors(['email'=>'Invalid credentials for the selected role.'])->onlyInput('email','role');
    }
    public function register(RegisterRequest $r) {   // students only; the Superadmin creates supervisor and coordinator accounts
        $d = $r->validated();
        $user = DB::transaction(function () use ($d) {
            $u = User::create(['name'=>$d['name'],'email'=>$d['email'],'password'=>$d['password'],'role'=>'student']);
            Trainee::create(['user_id'=>$u->id,'company_id'=>$d['company_id'],'supervisor_id'=>$d['supervisor_id'],
                'student_no'=>$d['student_no'],'course'=>$d['course'],'year_level'=>$d['year_level']]);
            return $u;
        });
        Auth::login($user);
        return redirect()->route('dashboard');
    }
    public function logout(Request $r) {
        Auth::logout(); $r->session()->invalidate(); $r->session()->regenerateToken();
        return redirect('/login');
    }
}
