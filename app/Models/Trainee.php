<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Trainee extends Model {
    protected $fillable=['user_id','company_id','supervisor_id','student_no','course','year_level','required_hours'];
    public function user(){return $this->belongsTo(User::class);}
    public function supervisor(){return $this->belongsTo(User::class,'supervisor_id');}
    public function company(){return $this->belongsTo(Company::class);}
    public function logs(){return $this->hasMany(AttendanceLog::class);}
    public function reports(){return $this->hasMany(Report::class);}
}
