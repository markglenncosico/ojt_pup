@extends('layout')@section('content')
@php($in='w-full border rounded-lg p-2.5')
<form method="POST" action="/settings" class="max-w-xl bg-white p-8 rounded-2xl shadow-sm space-y-3">@csrf @method('PUT')
<div class="text-xs font-bold tracking-widest text-pup-700">ACCOUNT</div><h1 class="text-3xl font-extrabold">Settings</h1>
@foreach($errors->all() as $e)<p class="text-red-600 text-sm">{{ $e }}</p>@endforeach
<label class="text-xs text-slate-500">Full name</label><input name="name" value="{{ old('name',$u->name) }}" class="{{ $in }}" required>
<label class="text-xs text-slate-500">Email</label><input name="email" type="email" value="{{ old('email',$u->email) }}" class="{{ $in }}" required>
<hr class="my-2"><p class="text-sm font-semibold">Change password <span class="font-normal text-slate-500">(leave blank to keep current)</span></p>
<input name="current_password" type="password" placeholder="Current password" class="{{ $in }}">
<input name="password" type="password" placeholder="New password (min 8)" class="{{ $in }}">
<input name="password_confirmation" type="password" placeholder="Confirm new password" class="{{ $in }}">
<button class="bg-pup-700 text-white rounded-lg px-6 py-2.5 font-semibold">Save settings</button></form>
@endsection
