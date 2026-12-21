<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AttendanceLog extends Model {
    protected $fillable=['trainee_id','log_date','time_in','time_out','status','remarks'];
    protected $casts=['log_date'=>'date'];
    public function trainee(){return $this->belongsTo(Trainee::class);}
}
