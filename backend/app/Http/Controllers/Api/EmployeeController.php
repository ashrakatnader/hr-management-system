<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query=Employee::with('department');
        if($request->filled('search')){$search=$request->search;$query->where(fn($q)=>$q->where('first_name','like',"%$search%")->orWhere('last_name','like',"%$search%")->orWhere('employee_number','like',"%$search%")->orWhere('email','like',"%$search%")); }
        if($request->filled('department_id'))$query->where('department_id',$request->department_id);
        if($request->filled('status'))$query->where('status',$request->status);
        return $query->latest()->paginate(25);
    }
    public function store(Request $request)
    {
        $data=$request->validate(['employee_number'=>'required|string|max:50|unique:employees','first_name'=>'required|string|max:100','last_name'=>'required|string|max:100','email'=>'required|email|unique:employees,email','phone'=>'nullable|string|max:30','national_id'=>'nullable|string|unique:employees,national_id','birth_date'=>'nullable|date','gender'=>'nullable|in:male,female,other','address'=>'nullable|string','department_id'=>'nullable|exists:departments,id','job_title'=>'required|string|max:255','employment_type'=>'required|in:full_time,part_time,contract,intern','status'=>'sometimes|in:active,on_leave,suspended,terminated','hire_date'=>'required|date','termination_date'=>'nullable|date','base_salary'=>'required|numeric|min:0','bank_name'=>'nullable|string','bank_account'=>'nullable|string']);
        return response()->json(Employee::create($data),201);
    }
    public function show(Employee $employee){return $employee->load(['department','attendances'=>fn($q)=>$q->latest()->limit(10),'leaveRequests','payrolls','reviews','documents']);}
    public function update(Request $request, Employee $employee)
    {
        $data=$request->validate(['employee_number'=>'sometimes|string|max:50|unique:employees,employee_number,'.$employee->id,'first_name'=>'sometimes|string|max:100','last_name'=>'sometimes|string|max:100','email'=>'sometimes|email|unique:employees,email,'.$employee->id,'phone'=>'nullable|string|max:30','national_id'=>'nullable|string|unique:employees,national_id,'.$employee->id,'birth_date'=>'nullable|date','gender'=>'nullable|in:male,female,other','address'=>'nullable|string','department_id'=>'nullable|exists:departments,id','job_title'=>'sometimes|string|max:255','employment_type'=>'sometimes|in:full_time,part_time,contract,intern','status'=>'sometimes|in:active,on_leave,suspended,terminated','hire_date'=>'sometimes|date','termination_date'=>'nullable|date','base_salary'=>'sometimes|numeric|min:0','bank_name'=>'nullable|string','bank_account'=>'nullable|string']);
        $employee->update($data);return $employee->load('department');
    }
    public function destroy(Employee $employee){$employee->delete();return response()->noContent();}
}
