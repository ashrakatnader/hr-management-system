<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeaveRequest extends Model
{
    protected $fillable = ['employee_id','leave_type','start_date','end_date','days','reason','status','approved_by','approved_at','rejection_reason'];
    protected function casts(): array { return ['start_date'=>'date','end_date'=>'date','approved_at'=>'datetime','days'=>'decimal:1']; }
    public function employee() { return $this->belongsTo(Employee::class); }
    public function approver() { return $this->belongsTo(User::class, 'approved_by'); }
}
