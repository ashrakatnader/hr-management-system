<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    protected $fillable = ['employee_id','year','month','base_salary','allowances','deductions','overtime_pay','tax','net_salary','status','payment_date','details'];
    protected function casts(): array { return ['payment_date'=>'date','details'=>'array','base_salary'=>'decimal:2','allowances'=>'decimal:2','deductions'=>'decimal:2','overtime_pay'=>'decimal:2','tax'=>'decimal:2','net_salary'=>'decimal:2']; }
    public function employee() { return $this->belongsTo(Employee::class); }
}
