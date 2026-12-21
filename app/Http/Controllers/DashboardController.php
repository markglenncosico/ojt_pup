<?php
namespace App\Http\Controllers;
use App\Models\{Trainee,AttendanceLog,Report,Company};

class DashboardController extends Controller {
    public function index() {
        $u = auth()->user();
        if ($u->role === 'superadmin') return view('superadmin', ['companies'=>Company::orderBy('name')->get(['id','name'])]);
        if ($u->role === 'student') {
            $t = $u->trainee()->with('company','supervisor')->firstOrFail();
            $done = (float) $t->logs()->where('status','approved')->sum('hours');
            return view('student', [
                't'=>$t,'done'=>$done,'pct'=>min(100, round($done/max(1,$t->required_hours)*100,1)),
                'logs'=>$t->logs()->latest('log_date')->take(8)->get(),
                'open'=>$t->logs()->whereDate('log_date', today())->whereNull('time_out')->first(),
                'reports'=>$t->reports()->latest('report_date')->take(10)->get(),
            ]);
        }
        if ($u->role === 'supervisor') {
            $trainees = Trainee::with('user')->where('supervisor_id',$u->id)->withSum(['logs as done'=>fn($q)=>$q->where('status','approved')],'hours')->get();
            $ids = $trainees->pluck('id');
            return view('supervisor', [
                'company'=>$u->supervisorProfile->company, 'trainees'=>$trainees,
                'logs'=>AttendanceLog::with('trainee.user')->whereIn('trainee_id',$ids)->where('status','pending')->whereNotNull('time_out')->get(),
                'reports'=>Report::with('trainee.user')->whereIn('trainee_id',$ids)->where('status','pending')->get(),
            ]);
        }
        $rows = Trainee::with('user','company')->withSum(['logs as done'=>fn($q)=>$q->where('status','approved')],'hours')->get();
        return view('coordinator', ['rows'=>$rows,
            'companies'=>Company::withCount(['trainees','supervisors'])->orderBy('name')->get(),
            'avg'=>round($rows->avg(fn($t)=>($t->done ?? 0)/max(1,$t->required_hours)*100),1)]);
    }
}
