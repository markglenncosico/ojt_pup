@extends('auth.shell')@section('headline','Create your OJT account.')@section('form')
@php($in = 'w-full border rounded-xl p-3 bg-gold-50')
<form method="POST" action="/register" id="reg" class="space-y-3">@csrf
<div class="text-xs font-bold tracking-widest text-pup-700">REGISTER</div><h1 class="text-4xl font-extrabold">Create account</h1><p class="text-sm text-slate-500">Student registration. Supervisor and School Coordinator accounts are created by the administrator.</p>
@foreach($errors->all() as $e)<p class="text-red-600 text-sm">{{ $e }}</p>@endforeach
<div class="space-y-3">
 <input name="name" value="{{ old('name') }}" placeholder="Full name" class="{{ $in }}" required>
 <input name="email" type="email" value="{{ old('email') }}" placeholder="Email" class="{{ $in }}" required>
 <input name="password" type="password" placeholder="Password (min 8)" class="{{ $in }}" required>
 <input name="password_confirmation" type="password" placeholder="Confirm password" class="{{ $in }}" required></div>

<div class="space-y-3">
 <input name="student_no" value="{{ old('student_no') }}" placeholder="Student number" class="{{ $in }}" required>
 <input name="course" value="{{ old('course') }}" placeholder="Course (e.g. BSIT)" class="{{ $in }}" required>
 <select name="company_id" id="co" class="{{ $in }}" required><option value="" disabled hidden @selected(! old('company_id'))>Designated company</option>@foreach($companies as $c)<option value="{{ $c->id }}" @selected(old('company_id')==$c->id)>{{ $c->name }}</option>@endforeach</select>
 <select name="supervisor_id" id="sv" class="{{ $in }}" required></select>
 <select name="year_level" class="{{ $in }}" required><option value="" disabled hidden @selected(! old('year_level'))>Year level</option>@foreach(['4th year','OJT taker'] as $i => $label)<option value="{{ $i + 1 }}" @selected(old('year_level') == $i + 1)>{{ $label }}</option>@endforeach</select>

@if($companies->isEmpty())<p class="text-amber-600 text-sm">No companies yet. Please ask the School Coordinator to add the companies first.</p>@endif
<button class="w-full bg-pup-700 hover:bg-pup-800 text-white rounded-xl p-3.5 font-semibold">Create account</button>
<a href="/login" class="block text-center text-sm text-pup-700">Back to login</a></form>
<script>
const sups=@json($sups), f=document.getElementById('reg'), sv=document.getElementById('sv'), co=document.getElementById('co');
function fill(){const l=sups[co.value]||[];sv.innerHTML='<option value="">'+(co.value?(l.length?'Select your supervisor':'No supervisor registered for this company yet'):'Select company first')+'</option>'+l.map(s=>`<option value="${s.id}">${s.name}</option>`).join('');sv.value="{{ old('supervisor_id') }}"}
co.onchange=fill;fill();
</script>@endsection