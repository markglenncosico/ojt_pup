<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Company extends Model {
    protected $fillable=['name','address','created_by'];
    public function trainees(){return $this->hasMany(Trainee::class);}
    public function supervisors(){return $this->hasMany(SupervisorProfile::class);}
}
