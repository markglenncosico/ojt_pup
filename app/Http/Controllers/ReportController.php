<?php
namespace App\Http\Controllers;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller {
    public function store(Request $r)
    {
    $d = $r->validate([
        'report_date' => 'required|date|before_or_equal:today',
        'tasks' => 'required|min:10',
    ]);
    $traineeId = auth()->user()->trainee->id;

    $approved = Report::where('trainee_id', $traineeId)
        ->whereDate('report_date', $d['report_date'])
        ->where('status', 'approved')
        ->exists();

    if ($approved) {
        return back()->withErrors(['tasks' => 'This report is already approved.']);
    }

    Report::updateOrCreate(
        ['trainee_id' => $traineeId, 'report_date' => $d['report_date']],
        ['tasks' => $d['tasks'], 'status' => 'pending']
    );

    return back()->with('ok', 'Report submitted.');
}
    public function review(Request $r, Report $report) {
        abort_unless($report->trainee->supervisor_id === auth()->id(), 403);
        $report->update($r->validate(['status'=>'required|in:approved,rejected','feedback'=>'nullable|max:500']));
        return back();
    }
    
}
