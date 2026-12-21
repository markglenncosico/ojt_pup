<?php
namespace App\Http\Controllers;
use App\Http\Requests\SettingsRequest;
use Illuminate\Support\Arr;

class SettingsController extends Controller {
    public function edit() { return view('settings', ['u'=>auth()->user()]); }
    public function update(SettingsRequest $r) {
        $d = $r->validated();
        $r->user()->update(Arr::only($d, ['name','email']) + (empty($d['password']) ? [] : ['password'=>$d['password']]));
        return redirect()->route('settings.edit')->with('ok','Settings saved.');
    }
}
