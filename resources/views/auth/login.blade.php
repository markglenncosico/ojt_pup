@extends('auth.shell')@section('form')
<form method="POST" action="/login" class="space-y-4">@csrf
<div class="text-xs font-bold tracking-widest text-pup-700">LOGIN</div>
<div><h1 class="text-4xl font-extrabold">Welcome back</h1><p class="text-slate-500 mt-1">Choose who is logging in, then use your email address.</p></div>
@include('auth.partials.roles')
@error('email')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
<div><label class="text-sm font-semibold">Email</label><input name="email" type="email" value="{{ old('email') }}" class="mt-1 w-full border rounded-xl p-3 bg-gold-50" required></div>
<div><label class="text-sm font-semibold">Password</label><div class="relative mt-1"><input id="pw" name="password" type="password" class="w-full border rounded-xl p-3 pr-12 bg-gold-50" required>
 <button type="button" onclick="pw.type=pw.type==='password'?'text':'password'" class="absolute right-3 top-1/2 -translate-y-1/2 text-lg" aria-label="Show password">👁</button></div></div>
<button class="w-full bg-pup-700 hover:bg-pup-800 text-white rounded-xl p-3.5 font-semibold">⇥ Login</button>
<p class="text-center text-sm">Need an account? <a href="/register" class="font-bold text-pup-700">Register here</a></p></form>@endsection
