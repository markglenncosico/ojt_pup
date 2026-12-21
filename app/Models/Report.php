<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Report extends Model {
    protected $fillable=['trainee_id','report_date','tasks','status','feedback'];
    protected $casts=['report_date'=>'date'];
    public function trainee(){return $this->belongsTo(Trainee::class);}
}
