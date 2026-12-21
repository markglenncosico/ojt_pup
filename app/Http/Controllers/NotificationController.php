<?php
namespace App\Http\Controllers;
use App\Models\NotificationRead;
use App\Support\Notifications;
use Illuminate\Http\Request;

class NotificationController extends Controller {
    public function read(Request $r) {   // open one notification: mark read, then go to its section
        $d = $r->validate(['key'=>'required|max:100','href'=>'nullable|string|max:200']);
        NotificationRead::firstOrCreate(['user_id'=>auth()->id(),'notif_key'=>$d['key']]);
        $h = $d['href'] ?? '/dashboard';
        return redirect(str_starts_with($h, '/dashboard') ? $h : '/dashboard');
    }
    public function readAll() {
        $rows = collect(Notifications::for(auth()->user()))->where('read', false)
            ->map(fn($n) => ['user_id'=>auth()->id(),'notif_key'=>$n['key'],'created_at'=>now(),'updated_at'=>now()])->values()->all();
        if ($rows) NotificationRead::upsert($rows, ['user_id','notif_key'], ['updated_at']);
        return back();
    }
}
