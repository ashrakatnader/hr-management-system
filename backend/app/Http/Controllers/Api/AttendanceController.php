<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $query=Attendance::with('employee');
        if($request->filled('employee_id'))$query->where('employee_id',$request->employee_id);
        if($request->filled('date'))$query->whereDate('date',$request->date);
        if($request->filled('from'))$query->whereDate('date','>=',$request->from);
        if($request->filled('to'))$query->whereDate('date','<=',$request->to);
        return $query->latest('date')->paginate(50);
    }
    public function store(Request $request)
    {
        $data=$request->validate(['employee_id'=>'required|exists:employees,id','date'=>'required|date','check_in'=>'nullable|date','check_out'=>'nullable|date','work_minutes'=>'integer|min:0','late_minutes'=>'integer|min:0','overtime_minutes'=>'integer|min:0','status'=>'required|in:present,absent,late,leave,holiday,remote','notes'=>'nullable|string','check_in_location'=>'nullable|string','check_out_location'=>'nullable|string']);
        return response()->json(Attendance::updateOrCreate(['employee_id'=>$data['employee_id'],'date'=>$data['date']],$data),201);
    }
    public function show(Attendance $attendance){return $attendance->load('employee');}
    public function update(Request $request, Attendance $attendance)
    {
        $data=$request->validate(['check_in'=>'nullable|date','check_out'=>'nullable|date','work_minutes'=>'integer|min:0','late_minutes'=>'integer|min:0','overtime_minutes'=>'integer|min:0','status'=>'sometimes|in:present,absent,late,leave,holiday,remote','notes'=>'nullable|string','check_in_location'=>'nullable|string','check_out_location'=>'nullable|string']);
        $attendance->update($data);return $attendance->load('employee');
    }
    public function destroy(Attendance $attendance){$attendance->delete();return response()->noContent();}
    public function checkIn(Request $request)
    {
        $employeeId=$request->validate(['employee_id'=>'required|exists:employees,id'])['employee_id'];
        $employee=Employee::findOrFail($employeeId);$now=now();
        $attendance=Attendance::firstOrCreate(['employee_id'=>$employee->id,'date'=>$now->toDateString()],['status'=>'present','check_in'=>$now,'check_in_location'=>$request->string('location')->toString()]);
        if($attendance->check_in && $attendance->check_in->gt($now->copy()->subMinute())) return response()->json(['message'=>'Already checked in','attendance'=>$attendance],409);
        $attendance->update(['check_in'=>$attendance->check_in ?: $now,'check_in_location'=>$request->string('location')->toString()]);
        return response()->json($attendance->load('employee'));
    }
    public function checkOut(Request $request)
    {
        $employeeId=$request->validate(['employee_id'=>'required|exists:employees,id'])['employee_id'];
        $attendance=Attendance::where('employee_id',$employeeId)->whereDate('date',today())->firstOrFail();
        $now=now();$minutes=$attendance->check_in ? max(0,$attendance->check_in->diffInMinutes($now)) : 0;
        $attendance->update(['check_out'=>$now,'work_minutes'=>$minutes,'check_out_location'=>$request->string('location')->toString()]);
        return $attendance->load('employee');
    }
}
