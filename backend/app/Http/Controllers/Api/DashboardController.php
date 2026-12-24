<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Payroll;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){
        return [
            'employees'=>['total'=>Employee::count(),'active'=>Employee::where('status','active')->count(),'on_leave'=>Employee::where('status','on_leave')->count()],
            'attendance'=>['today'=>Attendance::whereDate('date',today())->count(),'present'=>Attendance::whereDate('date',today())->whereIn('status',['present','late','remote'])->count(),'late'=>Attendance::whereDate('date',today())->where('status','late')->count()],
            'leave_requests'=>['pending'=>LeaveRequest::where('status','pending')->count(),'approved'=>LeaveRequest::where('status','approved')->count()],
            'payroll'=>['draft'=>Payroll::where('status','draft')->count(),'paid'=>Payroll::where('status','paid')->sum('net_salary')],
            'recent_leaves'=>LeaveRequest::with('employee')->latest()->limit(5)->get(),
            'today_attendance'=>Attendance::with('employee')->whereDate('date',today())->latest('check_in')->limit(10)->get(),
        ];
    }
}
