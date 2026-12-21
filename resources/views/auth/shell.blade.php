<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>PUP OJT TrackMaster</title>
@include('partials.head')</head>
<body class="min-h-screen pup-page p-4 md:p-8 flex items-center justify-center text-slate-800">
<div class="w-full max-w-6xl grid md:grid-cols-2 rounded-2xl overflow-hidden shadow-2xl bg-white md:min-h-[680px] border-t-4 border-gold-400">
 <section class="relative hidden md:flex flex-col justify-between p-10 text-white pup-side overflow-hidden">
  <div class="relative flex items-center gap-4"><span class="rounded-full bg-white p-1 shrink-0"><img src="{{ asset('images/pup-logo.png') }}" alt="PUP seal" class="w-16 h-16"></span>
   <div><b class="text-lg leading-tight block">Polytechnic University of the Philippines</b><span class="text-sm text-gold-300">Calauan Campus · OJT TrackMaster</span></div></div>
  <div class="relative"><div class="text-xs font-bold tracking-widest text-gold-400">SECURE OJT ACCESS</div>
   <h2 class="text-5xl font-extrabold leading-tight mt-4">@yield('headline','On-the-job training monitoring starts here.')</h2>
   <p class="mt-5 text-pup-100 max-w-md">Sign in to continue to your assigned workspace for attendance, daily reports, and training progress.</p></div>
  <div class="relative border-t border-gold-400/40 pt-5 text-pup-100 text-sm">Student, Supervisor, and School Coordinator access</div>
 </section>
 <section class="flex items-center p-8 md:p-14"><div class="w-full"><div class="md:hidden flex items-center gap-3 mb-6"><img src="{{ asset('images/pup-logo.png') }}" alt="PUP seal" class="w-12 h-12"><div class="leading-tight"><b class="block text-pup-800">Polytechnic University of the Philippines</b><span class="text-xs text-slate-500">OJT TrackMaster</span></div></div>@yield('form')</div></section>
</div></body></html>