<?php
namespace App\Support;
use App\Models\{AttendanceLog,Report,Company,Trainee,NotificationRead};

/**
 * Bell notifications are derived from live data. Every item has a stable key;
 * a key stored in notification_reads means "this user already read it".
 * Item: ['icon','msg','href','key','read'].
 */
class Notifications {
    public static function for($u): array {
        $n = [];
        $add = function ($icon, $msg, $href, $key) use (&$n) { $n[] = compact('icon','msg','href','key'); };
        $d = today()->toDateString();
        if ($u->role === 'student' && $u->trainee) {
            $t = $u->trainee; $today = $t->logs()->whereDate('log_date', today())->first();
            if (!$today) $add('⏱', 'You haven’t clocked in today.', '/dashboard#timecard', "clockin:$d");
            elseif (!$today->time_out) $add('⏱', 'You’re clocked in. Don’t forget to clock out.', '/dashboard#timecard', "clockout:$d");
            if (!$t->reports()->whereDate('report_date', today())->exists()) $add('📝', 'Your daily report for today is not submitted yet.', '/dashboard#reports', "report:$d");
            foreach ($t->logs()->whereIn('status',['approved','rejected'])->where('updated_at','>=',now()->subDays(7))->latest('updated_at')->take(4)->get() as $l)
                $add($l->status === 'approved' ? '✅' : '❌', "Your attendance on {$l->log_date->format('M d')} was {$l->status}.", '/dashboard#attendance', "log:{$l->id}:{$l->status}");
            foreach ($t->reports()->where('status','!=','pending')->where('updated_at','>=',now()->subDays(7))->latest('updated_at')->take(4)->get() as $r)
                $add($r->status === 'approved' ? '✅' : '❌', "Your daily report for {$r->report_date->format('M d')} was {$r->status}." . ($r->feedback ? " Feedback: {$r->feedback}" : ''), '/dashboard#reports', "rep:{$r->id}:{$r->status}");
        } elseif ($u->role === 'supervisor') {
            $ids = Trainee::where('supervisor_id', $u->id)->pluck('id');
            $lq = AttendanceLog::whereIn('trainee_id',$ids)->where('status','pending')->whereNotNull('time_out');
            $rq = Report::whereIn('trainee_id',$ids)->where('status','pending');
            if ($c = $lq->count()) $add('🗓', "$c attendance log(s) waiting for your approval.", '/dashboard#queue', "pl:$c:".$lq->max('id'));
            if ($c = $rq->count()) $add('📝', "$c daily report(s) waiting for your review.", '/dashboard#queue', "pr:$c:".$rq->max('id'));
        } elseif ($u->role === 'coordinator') {
            $risk = Trainee::withSum(['logs as done'=>fn($q)=>$q->where('status','approved')],'hours')->get()
                ->filter(fn($t) => ($t->done ?? 0) / max(1,$t->required_hours) < .25)->count();
            if ($risk) $add('⚠', "$risk trainee(s) are at risk (below 25% of required hours).", '/dashboard#trainees', "risk:$risk");
            if ($c = Company::doesntHave('supervisors')->count()) $add('🏢', "$c company(ies) have no supervisor yet.", '/dashboard#companies', "nosup:$c");
        }
        $read = NotificationRead::where('user_id', $u->id)->pluck('notif_key')->all();
        return collect($n)->map(fn($i) => $i + ['read' => in_array($i['key'], $read)])->sortBy('read')->values()->all(); // unread first
    }
}
