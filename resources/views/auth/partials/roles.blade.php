@php($cur = old('role', request('role', 'student')))
<div class="grid grid-cols-3 gap-2">
@foreach(['student'=>'🎓 Student','supervisor'=>'🏢 Supervisor','coordinator'=>'🏫 Coordinator'] as $k=>$label)
 <label class="cursor-pointer"><input type="radio" name="role" value="{{ $k }}" class="peer sr-only" {{ $cur===$k?'checked':'' }}>
 <div class="text-center text-sm font-medium border rounded-lg py-2 peer-checked:bg-pup-700 peer-checked:text-white peer-checked:border-pup-700">{{ $label }}</div></label>
@endforeach</div>
