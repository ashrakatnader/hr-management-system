<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'employee_number','first_name','last_name','email','phone','national_id','birth_date','gender',
        'address','department_id','job_title','employment_type','status','hire_date','termination_date',
        'base_salary','bank_name','bank_account','profile_photo',
    ];

    protected function casts(): array
    {
        return ['birth_date' => 'date', 'hire_date' => 'date', 'termination_date' => 'date', 'base_salary' => 'decimal:2'];
    }

    public function department() { return $this->belongsTo(Department::class); }
    public function attendances() { return $this->hasMany(Attendance::class); }
    public function leaveRequests() { return $this->hasMany(LeaveRequest::class); }
    public function payrolls() { return $this->hasMany(Payroll::class); }
    public function reviews() { return $this->hasMany(PerformanceReview::class); }
    public function documents() { return $this->hasMany(Document::class); }
}
