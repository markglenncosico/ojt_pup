@extends('layout')@section('content')
@php($in='w-full border rounded-lg p-2.5')
<form method="POST" action="/profile" enctype="multipart/form-data" class="max-w-xl bg-white p-8 rounded-2xl shadow-sm space-y-3">@csrf @method('PUT')
<div class="text-xs font-bold tracking-widest text-pup-700">{{ strtoupper($u->role) }}</div><h1 class="text-3xl font-extrabold">My Profile</h1>
@foreach($errors->all() as $e)<p class="text-red-600 text-sm">{{ $e }}</p>@endforeach
<div class="flex items-center gap-4"><div id="pv">@include('partials.avatar',['user'=>$u,'size'=>'w-24 h-24 text-3xl'])</div>
 <div class="space-y-1 text-sm"><input type="file" id="avatar" name="avatar" accept="image/*" class="text-sm"><div class="text-xs text-slate-500">Any size is fine. Your photo is resized automatically.</div>
 @if($u->avatar_path)<label class="text-xs text-red-600"><input type="checkbox" name="remove_avatar" value="1"> Remove current picture</label>@endif</div></div>
<label class="text-xs text-slate-500">Nickname</label><input name="nickname" value="{{ old('nickname',$u->nickname) }}" maxlength="50" placeholder="What should we call you?" class="{{ $in }}">
<label class="text-xs text-slate-500">Bio</label><textarea name="bio" rows="3" maxlength="300" placeholder="Tell us a little about yourself…" class="{{ $in }}">{{ old('bio',$u->bio) }}</textarea>
<hr class="my-2">
@if($u->role==='student')
 <label class="text-xs text-slate-500">Student number</label><input name="student_no" value="{{ old('student_no',$p->student_no) }}" class="{{ $in }}" required>
 <label class="text-xs text-slate-500">Course</label><input name="course" value="{{ old('course',$p->course) }}" class="{{ $in }}" required>
 <label class="text-xs text-slate-500">Year level</label><select name="year_level" class="{{ $in }}">@for($i=1;$i<=6;$i++)<option value="{{ $i }}" @selected(old('year_level',$p->year_level)==$i)>Year {{ $i }}</option>@endfor</select>
 <p class="text-sm bg-slate-50 rounded-lg p-3">Company: <b>{{ $p->company->name }}</b> · Supervisor: <b>{{ $p->supervisor->name ?? '—' }}</b> <span class="text-slate-500">(set at registration; the coordinator manages companies)</span></p>
@elseif($u->role==='supervisor')
 <label class="text-xs text-slate-500">Position</label><input name="position" value="{{ old('position',$p->position) }}" class="{{ $in }}" required>
 <label class="text-xs text-slate-500">Contact number</label><input name="contact_no" value="{{ old('contact_no',$p->contact_no) }}" class="{{ $in }}" required>
 <p class="text-sm bg-slate-50 rounded-lg p-3">Company: <b>{{ $p->company->name }}</b></p>
@elseif($u->role==='coordinator')
 <label class="text-xs text-slate-500">Employee number</label><input name="employee_no" value="{{ old('employee_no',$p->employee_no) }}" class="{{ $in }}" required>
 <label class="text-xs text-slate-500">Department</label><input name="department" value="{{ old('department',$p->department) }}" class="{{ $in }}" required>
@endif
<button class="bg-pup-700 text-white rounded-lg px-6 py-2.5 font-semibold">Save profile</button></form>
<script>
document.getElementById('avatar').addEventListener('change', async e => {
  const f = e.target.files[0]; if (!f || !f.type.startsWith('image/')) return;
  const img = await createImageBitmap(f).catch(() => null); if (!img) return;
  const k = Math.min(1, 800 / Math.max(img.width, img.height)), c = document.createElement('canvas');
  c.width = Math.round(img.width * k); c.height = Math.round(img.height * k);
  const x = c.getContext('2d'); x.fillStyle = '#fff'; x.fillRect(0, 0, c.width, c.height); x.drawImage(img, 0, 0, c.width, c.height);
  c.toBlob(b => { const nf = new File([b], 'avatar.jpg', {type: 'image/jpeg'}), dt = new DataTransfer(); dt.items.add(nf); e.target.files = dt.files;
    document.getElementById('pv').innerHTML = '<img src="' + URL.createObjectURL(nf) + '" class="w-24 h-24 rounded-full object-cover">'; }, 'image/jpeg', .85);
});
</script>
@endsection
