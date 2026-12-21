@if($user->avatar_url)<img src="{{ $user->avatar_url }}" alt="" class="{{ $size }} rounded-full object-cover shrink-0">
@else<div class="{{ $size }} rounded-full bg-pup-700 text-white grid place-items-center font-bold shrink-0">{{ strtoupper(mb_substr($user->name,0,1)) }}</div>@endif
