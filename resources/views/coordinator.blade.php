@extends('layout')@section('content')
<div class="pup-hero rounded-2xl shadow-sm p-6"><div class="text-xs font-bold tracking-widest text-gold-400">SCHOOL COORDINATOR</div><h1 class="text-3xl font-extrabold">Welcome back, {{ auth()->user()->display_name }}!</h1><p class="text-pup-100">Manage partner companies and monitor every trainee.</p></div>
<div class="grid md:grid-cols-4 gap-4">
@foreach([['TOTAL TRAINEES',$rows->count()],['PARTNER COMPANIES',$companies->count()],['AVG COMPLETION',$avg.'%'],['AT-RISK',$rows->filter(fn($t)=>($t->done??0)/max(1,$t->required_hours)<.25)->count()]] as [$k,$v])
<div class="bg-white rounded-2xl p-5 shadow-sm"><div class="text-xs text-slate-500">{{ $k }}</div><div class="text-2xl font-bold">{{ $v }}</div></div>@endforeach</div>

<div class="bg-white rounded-2xl p-5 shadow-sm space-y-3"><h2 id="companies" class="font-semibold scroll-mt-24">Partner Companies <span class="text-xs text-slate-500 font-normal">(only these appear in registration)</span></h2>
@foreach($errors->all() as $e)<p class="text-red-600 text-sm">{{ $e }}</p>@endforeach
<form method="POST" action="/companies" class="flex gap-2 flex-wrap">@csrf
 <input name="name" placeholder="Company name" class="border rounded-lg p-2 flex-1 min-w-40" required><input name="address" placeholder="Address (optional)" class="border rounded-lg p-2 flex-1 min-w-40">
 <button class="bg-pup-700 text-white px-4 rounded-lg font-semibold">+ Add company</button></form>
<table class="w-full text-sm"><tr class="text-left text-xs text-slate-500"><th>Name</th><th>Address</th><th>Trainees</th><th>Supervisors</th><th></th></tr>
@foreach($companies as $c)<tr class="border-t"><form method="POST" action="/companies/{{ $c->id }}" id="u{{ $c->id }}">@csrf @method('PUT')</form>
<td class="py-1.5"><input form="u{{ $c->id }}" name="name" value="{{ $c->name }}" class="border rounded p-1 w-full"></td>
<td><input form="u{{ $c->id }}" name="address" value="{{ $c->address }}" class="border rounded p-1 w-full"></td>
<td class="text-center">{{ $c->trainees_count }}</td><td class="text-center">{{ $c->supervisors_count }}</td>
<td class="whitespace-nowrap"><button form="u{{ $c->id }}" class="text-pup-700 text-xs mr-2">save</button><button form="d{{ $c->id }}" class="text-red-600 text-xs" onclick="return confirm('Delete company?')">delete</button></td></tr>@endforeach</table>
@foreach($companies as $c)<form method="POST" action="/companies/{{ $c->id }}" id="d{{ $c->id }}">@csrf @method('DELETE')</form>@endforeach</div>

<div class="bg-white rounded-2xl p-5 shadow-sm overflow-x-auto"><h2 id="trainees" class="font-semibold mb-2 scroll-mt-24">Master Trainee Directory</h2>
<table class="w-full text-sm"><tr class="text-left text-xs text-slate-500"><th>Trainee</th><th>Student No.</th><th>Company</th><th>Course</th><th>Hours</th><th>Progress</th><th>Status</th></tr>
@foreach($rows as $t)@php($d=(float)($t->done??0))@php($p=min(100,round($d/max(1,$t->required_hours)*100,1)))
<tr class="border-t"><td class="py-2 font-medium">{{ $t->user->name }}</td><td>{{ $t->student_no }}</td><td>{{ $t->company->name }}</td><td>{{ $t->course }} - {{ $t->year_level }}</td><td>{{ $d }}/{{ $t->required_hours }}</td>
<td class="w-32"><div class="h-2 bg-slate-200 rounded"><div class="h-2 bg-pup-700 rounded" style="width:{{ $p }}%"></div></div></td>
<td><span class="text-xs px-2 py-0.5 rounded {{ $p<25?'bg-red-100 text-red-700':'bg-gold-100 text-pup-800' }}">{{ $p<25?'At Risk':'On Track' }}</span></td></tr>@endforeach</table></div>
@endsection
