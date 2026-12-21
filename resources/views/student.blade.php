@extends('layout')@section('content')
<div class="pup-hero rounded-2xl shadow-sm p-6 flex justify-between flex-wrap gap-4"><div><div class="text-xs font-bold tracking-widest text-gold-400">TRAINEE PORTAL</div><h1 class="text-3xl font-extrabold">Welcome back, {{ auth()->user()->display_name }}!</h1>
 <p class="text-pup-100">{{ $t->company->name }} • Supervisor: {{ $t->supervisor->name ?? '—' }}</p></div>
 <div class="bg-white/20 text-white rounded-xl px-5 py-2 text-right"><div class="text-xs">Required {{ $t->required_hours }} hrs</div><div class="text-xl font-bold">{{ $done }} hrs rendered</div></div></div>
<div class="grid md:grid-cols-3 gap-4">
 <div class="bg-white rounded-2xl p-5 shadow-sm"><div class="text-xs text-slate-500">PROGRESS</div><div class="text-2xl font-bold">{{ $pct }}%</div><div class="h-2 bg-slate-200 rounded mt-2"><div class="h-2 bg-pup-700 rounded" style="width:{{ $pct }}%"></div></div></div>
 <div class="bg-white rounded-2xl p-5 shadow-sm"><div class="text-xs text-slate-500">REMAINING</div><div class="text-2xl font-bold">{{ max(0,$t->required_hours-$done) }} hrs</div></div>
 <div class="bg-white rounded-2xl p-5 shadow-sm"><div class="text-xs text-slate-500">PENDING VERIFICATION</div><div class="text-2xl font-bold">{{ $logs->where('status','pending')->count() }} logs</div></div></div>
<div class="grid md:grid-cols-3 gap-4">
 <div class="bg-white rounded-2xl p-5 shadow-sm space-y-3"><h2 id="timecard" class="font-semibold scroll-mt-24">Digital Timecard</h2><div class="text-sm text-slate-500">{{ now()->format('l, M d, Y') }}</div>
  @if(!$open && !$logs->firstWhere('log_date', today()))<form method="POST" action="/attendance">@csrf<button class="w-full bg-pup-700 text-white rounded-lg p-2.5 font-semibold">Clock In Now</button></form>
  @elseif($open)<div class="text-sm">In since <b>{{ $open->time_in }}</b></div><form method="POST" action="/attendance/{{ $open->id }}/out">@csrf @method('PUT')<button class="w-full bg-rose-600 text-white rounded-lg p-2.5 font-semibold">Clock Out</button></form>
  @else<div class="text-sm text-emerald-600">Done for today ✔</div>@endif</div>
 <div class="bg-white rounded-2xl p-5 shadow-sm md:col-span-2 overflow-x-auto"><h2 id="attendance" class="font-semibold mb-2 scroll-mt-24">Recent Attendance</h2>
  <table class="w-full text-sm"><tr class="text-left text-xs text-slate-500"><th>Date</th><th>In</th><th>Out</th><th>Hrs</th><th>Status</th><th></th></tr>
  @foreach($logs as $l)<tr class="border-t"><td class="py-1.5">{{ $l->log_date->format('Y-m-d') }}</td><td>{{ $l->time_in }}</td><td>{{ $l->time_out ?? '—' }}</td><td>{{ $l->hours }}</td><td>{{ $l->status }}</td>
  <td>@if($l->status==='pending')<form method="POST" action="/attendance/{{ $l->id }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="text-red-600 text-xs">delete</button></form>@endif</td></tr>@endforeach</table></div></div>
<div class="grid md:grid-cols-2 gap-4">
 <form method="POST" action="/reports" class="bg-white rounded-2xl p-5 shadow-sm space-y-3">@csrf<h2 id="reports" class="font-semibold scroll-mt-24">Daily Accomplishment Report</h2>
  @foreach($errors->all() as $e)<p class="text-red-600 text-sm">{{ $e }}</p>@endforeach
  <input name="report_date" type="date" value="{{ old('report_date', today()->toDateString()) }}" max="{{ today()->toDateString() }}" class="w-full border rounded-lg p-2" required>
  <textarea name="tasks" rows="4" placeholder="Tasks completed & key accomplishments…" class="w-full border rounded-lg p-2" required></textarea>
  <button class="w-full bg-pup-700 text-white rounded-lg p-2.5 font-semibold">Submit for Verification</button></form>
 <div class="bg-white rounded-2xl p-5 shadow-sm space-y-2"><h2 class="font-semibold">Supervisor Feedback</h2>
  @forelse($reports as $r)<div class="border rounded-lg p-3 text-sm"><b>{{ $r->report_date->format('M d, Y') }}</b> <span class="text-xs bg-slate-100 px-2 rounded">{{ $r->status }}</span><p class="text-slate-600">{{ $r->feedback ?? 'Awaiting review' }}</p></div>@empty<p class="text-sm text-slate-500">No reports yet.</p>@endforelse</div></div>
@endsection
