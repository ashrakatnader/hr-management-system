<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = ['employee_id','date','check_in','check_out','work_minutes','late_minutes','overtime_minutes','status','check_in_location','check_out_location','notes'];
    protected function casts(): array { return ['date'=>'date','check_in'=>'datetime','check_out'=>'datetime']; }
    public function employee() { return $this->belongsTo(Employee::class); }
}
