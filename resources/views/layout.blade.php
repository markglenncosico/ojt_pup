<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>PUP OJT TrackMaster</title>
@include('partials.head')</head>
<body class="bg-stone-50 text-slate-800 min-h-screen">
@auth
@php($u = auth()->user())
@php($nav = match($u->role) {
  'student'=>[['Dashboard','/dashboard','▦']],
  'supervisor'=>[['Dashboard','/dashboard','▦'],['Verification Queue','/dashboard#queue','✔'],['My Trainees','/dashboard#trainees','👥']],
  'superadmin'=>[['Dashboard','/dashboard','▦'],['Create Account','/dashboard#create','➕']],
  default=>[['Dashboard','/dashboard','▦'],['Partner Companies','/dashboard#companies','🏢'],['Trainee Directory','/dashboard#trainees','👥']] })
@php($item = 'flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-pup-100 hover:bg-white/10 hover:text-white')
<aside id="sb" class="fixed inset-y-0 left-0 z-30 w-72 bg-gradient-to-b from-pup-800 to-pup-900 border-r-4 border-gold-400 text-white flex flex-col p-4 -translate-x-full md:translate-x-0 transition-transform">
 <div class="flex items-center gap-3 px-2 pb-5 border-b border-white/10"><span class="rounded-full bg-white p-0.5 shrink-0"><img src="{{ asset('images/pup-logo.png') }}" alt="PUP" class="w-12 h-12"></span>
  <div><div class="font-bold leading-tight">OJT TrackMaster</div><div class="text-[11px] leading-tight text-gold-300">Polytechnic University of the Philippines</div><div class="text-xs tracking-widest text-pup-200 uppercase mt-0.5">{{ $u->role }}</div></div></div>
 <nav class="flex-1 overflow-y-auto py-4 space-y-1">
  @foreach($nav as [$label,$href,$ico])<a href="{{ $href }}" class="{{ $item }} {{ $loop->first && request()->is('dashboard') ? '!bg-gold-400 !text-pup-900' : '' }}"><span class="w-5 text-center">{{ $ico }}</span>{{ $label }}</a>@endforeach
  <div class="pt-5 pb-1 px-4 text-xs font-bold tracking-widest text-pup-300">ACCOUNT</div>
  <a href="/profile" class="{{ $item }} {{ request()->is('profile') ? '!bg-gold-400 !text-pup-900' : '' }}"><span class="w-5 text-center">👤</span>Profile</a>
  <a href="/settings" class="{{ $item }} {{ request()->is('settings') ? '!bg-gold-400 !text-pup-900' : '' }}"><span class="w-5 text-center">⚙</span>Settings</a></nav>
 @if($u->role === 'superadmin')<form method="POST" action="/logout" class="border-t border-white/10 pt-3">@csrf<button class="{{ $item }} w-full"><span class="w-5 text-center">⎋</span>Logout</button></form>@endif
</aside>
<div class="md:ml-72">
 <header class="flex items-center justify-between px-6 py-4">
  <div class="flex items-center gap-3"><button onclick="document.getElementById('sb').classList.toggle('-translate-x-full')" class="md:hidden text-2xl" aria-label="Menu">☰</button>
   <div><div class="text-xs font-semibold tracking-widest text-slate-500 uppercase">OJT TrackMaster / {{ $u->role }}</div><div class="text-xl font-bold">{{ now()->format('l, F j, Y') }}</div></div></div>
  <div class="flex items-center gap-3">@php($unread = collect($notes)->where('read', false)->count())
   <details class="relative"><summary class="list-none cursor-pointer relative bg-white border rounded-xl w-11 h-11 grid place-items-center" title="Notifications">🔔@if($unread)<span class="absolute -top-1.5 -right-1.5 bg-red-600 text-white text-[10px] font-bold rounded-full min-w-5 h-5 px-1 grid place-items-center">{{ $unread }}</span>@endif</summary>
    <div class="absolute right-0 mt-2 w-80 max-w-[90vw] bg-white border rounded-xl shadow-lg z-40 max-h-[70vh] overflow-y-auto">
     <div class="px-4 py-3 border-b flex items-center justify-between"><span class="font-semibold text-sm">Notifications @if($unread)<span class="ml-1 text-xs bg-gold-100 text-pup-800 rounded-full px-2 py-0.5">{{ $unread }} new</span>@endif</span>
      @if($unread)<form method="POST" action="/notifications/read-all">@csrf<button class="text-xs text-pup-700 font-semibold hover:underline">Mark all as read</button></form>@endif</div>
     @forelse($notes as $n)<form method="POST" action="/notifications/read">@csrf<input type="hidden" name="key" value="{{ $n['key'] }}"><input type="hidden" name="href" value="{{ $n['href'] }}">
      <button class="w-full text-left flex gap-3 px-4 py-3 text-sm border-b last:border-0 hover:bg-slate-50 {{ $n['read'] ? 'text-slate-500' : 'bg-gold-50 font-semibold text-slate-800' }}"><span>{{ $n['icon'] }}</span><span class="flex-1">{{ $n['msg'] }}</span>@unless($n['read'])<span class="w-2.5 h-2.5 rounded-full bg-pup-700 mt-1.5 shrink-0"></span>@endunless</button></form>
     @empty<p class="px-4 py-6 text-sm text-slate-500 text-center">You’re all caught up 🎉</p>@endforelse</div></details>
   <details class="relative"><summary class="list-none cursor-pointer flex items-center gap-2 bg-white border rounded-xl px-3 py-1.5">@include('partials.avatar',['user'=>$u,'size'=>'w-8 h-8 text-sm'])<b class="hidden sm:block">{{ $u->display_name }}</b><span class="text-xs">▾</span></summary>
    <div class="absolute right-0 mt-2 w-44 bg-white border rounded-xl shadow-lg p-1 text-sm z-40"><a href="/profile" class="block px-3 py-2 rounded-lg hover:bg-slate-100">Profile</a><a href="/settings" class="block px-3 py-2 rounded-lg hover:bg-slate-100">Settings</a>
     <form method="POST" action="/logout">@csrf<button class="w-full text-left px-3 py-2 rounded-lg hover:bg-slate-100 text-red-600">Logout</button></form></div></details></div>
 </header>
@endauth
<main class="max-w-6xl mx-auto p-6 pt-2 space-y-6">
@if(session('ok'))<div class="bg-emerald-100 text-emerald-800 px-4 py-2 rounded-lg text-sm">{{ session('ok') }}</div>@endif
@yield('content')</main>
@auth</div>@endauth
</body></html>
