<?php
namespace App\Http\Controllers;
use App\Models\AttendanceLog;
use Illuminate\Http\Request;

class AttendanceController extends Controller {
    public function store() { // CREATE
        $t = auth()->user()->trainee;
        AttendanceLog::firstOrCreate(['trainee_id'=>$t->id,'log_date'=>today()], ['time_in'=>now()->format('H:i:s')]);
        return back()->with('ok','Clocked in.');
    }
    public function clockOut(AttendanceLog $log)
{
    abort_unless($log->trainee_id === auth()->user()->trainee->id, 403);
    abort_unless($log->status === 'pending' && ! $log->time_out && $log->log_date->isToday(), 403);

    $log->update(['time_out' => now()->format('H:i:s')]);

    return back()->with('ok', 'Clocked out.');
}
    public function review(Request $r, AttendanceLog $log) { // supervisor approves / rejects
        abort_unless($log->trainee->supervisor_id === auth()->id(), 403);
        $log->update($r->validate(['status'=>'required|in:approved,rejected']));
        return back();
    }
    public function destroy(AttendanceLog $log) { // DELETE (own pending only)
        abort_unless($log->trainee_id === auth()->user()->trainee->id && $log->status === 'pending', 403);
        $log->delete(); return back();
    }
}
