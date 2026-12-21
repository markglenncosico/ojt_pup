<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable {
    protected $fillable = ['name','email','password','role','nickname','bio','avatar_path']; // mass-assignment whitelist
    protected $hidden = ['password','remember_token'];
    protected function casts(): array { return ['password'=>'hashed']; }
    protected function displayName(): Attribute { return Attribute::get(fn() => $this->nickname ?: $this->name); }
    protected function avatarUrl(): Attribute { return Attribute::get(fn() => $this->avatar_path ? asset('storage/'.$this->avatar_path) : null); }
    public function trainee() { return $this->hasOne(Trainee::class); }
    public function supervisorProfile() { return $this->hasOne(SupervisorProfile::class); }
    public function coordinatorProfile() { return $this->hasOne(CoordinatorProfile::class); }
}
