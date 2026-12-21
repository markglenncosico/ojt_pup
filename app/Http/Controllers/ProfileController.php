<?php
namespace App\Http\Controllers;
use App\Http\Requests\ProfileRequest;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\{DB,Storage};

class ProfileController extends Controller {
    public function edit() {
        $u = auth()->user();
        $p = match ($u->role) {
            'student' => $u->trainee->load('company','supervisor'),
            'supervisor' => $u->supervisorProfile->load('company'),
            default => $u->coordinatorProfile,
        };
        return view('profile', ['u'=>$u,'p'=>$p]);
    }
    public function update(ProfileRequest $r) {
        $d = $r->validated(); $u = $r->user();
        DB::transaction(function () use ($r, $d, $u) {
            $user = Arr::only($d, ['nickname','bio']);
            if ($r->hasFile('avatar') || $r->boolean('remove_avatar')) {
                if ($u->avatar_path) Storage::disk('public')->delete($u->avatar_path);
                $user['avatar_path'] = $r->hasFile('avatar') ? $r->file('avatar')->store('avatars','public') : null;
            }
            $u->update($user);
            match ($u->role) {
                'student' => $u->trainee->update(Arr::only($d, ['student_no','course','year_level'])),
                'supervisor' => $u->supervisorProfile->update(Arr::only($d, ['position','contact_no'])),
                'coordinator' => $u->coordinatorProfile->update(Arr::only($d, ['employee_no','department'])),
                default => null,   // superadmin has no profile table
            };
        });
        return redirect()->route('profile.edit')->with('ok','Profile updated.');
    }
}
