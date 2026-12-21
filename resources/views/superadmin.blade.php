@extends('layout')@section('content')
@php($in = 'w-full border rounded-lg p-2.5')
<div class="pup-hero rounded-2xl shadow-sm p-6"><div class="text-xs font-bold tracking-widest text-gold-400">SUPERADMIN</div><h1 class="text-3xl font-extrabold">Welcome back, {{ auth()->user()->display_name }}!</h1>
 <p class="text-pup-100">Create School Coordinator and Supervisor accounts. Students register by themselves.</p></div>

<div id="create" class="bg-white rounded-2xl p-5 shadow-sm scroll-mt-24 space-y-3"><h2 class="font-semibold">Create account</h2>
@foreach($errors->all() as $e)<p class="text-red-600 text-sm">{{ $e }}</p>@endforeach
<form method="POST" action="/accounts" id="acc" class="grid md:grid-cols-2 gap-3">@csrf
 <select name="role" id="role" class="{{ $in }}" required>
  <option value="coordinator" @selected(old('role','coordinator')==='coordinator')>School Coordinator</option>
  <option value="supervisor" @selected(old('role')==='supervisor')>Company Supervisor</option></select>
 <input name="name" value="{{ old('name') }}" placeholder="Full name" class="{{ $in }}" required>
 <input name="email" type="email" value="{{ old('email') }}" placeholder="Email" class="{{ $in }}" required>
 <input name="password" type="text" placeholder="Temporary password (min 8)" class="{{ $in }}" required>
 <div data-role="coordinator" style="display:contents">
  <input name="employee_no" value="{{ old('employee_no') }}" placeholder="Employee number" class="{{ $in }}" required>
  <input name="department" value="{{ old('department') }}" placeholder="Department" class="{{ $in }}" required></div>
 <div data-role="supervisor" style="display:contents">
  <select name="company_id" class="{{ $in }}" required><option value="">Company</option>@foreach($companies as $c)<option value="{{ $c->id }}" @selected(old('company_id')==$c->id)>{{ $c->name }}</option>@endforeach</select>
  <input name="position" value="{{ old('position') }}" placeholder="Position / job title" class="{{ $in }}" required>
  <input name="contact_no" value="{{ old('contact_no') }}" placeholder="Contact number" class="{{ $in }}" required></div>
 <button class="md:col-span-2 bg-pup-700 hover:bg-pup-800 text-white rounded-lg p-2.5 font-semibold">+ Create account</button>
</form>
@if($companies->isEmpty())<p class="text-amber-600 text-sm">No companies yet. Create the coordinator first, then the coordinator adds the companies. After that you can create supervisors.</p>@endif
<p class="text-xs text-slate-500">The person can change the password later in Settings.</p></div>
<script>
const roleSel=document.getElementById('role');
function showRole(){document.querySelectorAll('#acc [data-role]').forEach(d=>{const on=d.dataset.role===roleSel.value;d.style.display=on?'contents':'none';d.querySelectorAll('input,select').forEach(i=>i.disabled=!on)})}
roleSel.onchange=showRole;showRole();
</script>
@endsection
