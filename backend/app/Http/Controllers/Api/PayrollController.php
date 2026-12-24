<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payroll;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $query=Payroll::with('employee.department');
        if($request->filled('employee_id'))$query->where('employee_id',$request->employee_id);
        if($request->filled('year'))$query->where('year',$request->year);
        if($request->filled('month'))$query->where('month',$request->month);
        if($request->filled('status'))$query->where('status',$request->status);
        return $query->latest()->paginate(25);
    }
    public function store(Request $request)
    {
        $data=$request->validate(['employee_id'=>'required|exists:employees,id','year'=>'required|integer|min:2020|max:2100','month'=>'required|integer|min:1|max:12','base_salary'=>'required|numeric|min:0','allowances'=>'sometimes|numeric|min:0','deductions'=>'sometimes|numeric|min:0','overtime_pay'=>'sometimes|numeric|min:0','tax'=>'sometimes|numeric|min:0','status'=>'sometimes|in:draft,approved,paid,cancelled','payment_date'=>'nullable|date','details'=>'nullable|array']);
        $allowances=(float)($data['allowances']??0);$deductions=(float)($data['deductions']??0);$overtime=(float)($data['overtime_pay']??0);$tax=(float)($data['tax']??0);
        $data['net_salary']=$data['base_salary']+$allowances+$overtime-$deductions-$tax;
        $payroll=Payroll::updateOrCreate(['employee_id'=>$data['employee_id'],'year'=>$data['year'],'month'=>$data['month']],$data);
        return response()->json($payroll->load('employee'),201);
    }
    public function show(Payroll $payroll){return $payroll->load('employee.department');}
    public function update(Request $request, Payroll $payroll)
    {
        $data=$request->validate(['base_salary'=>'sometimes|numeric|min:0','allowances'=>'sometimes|numeric|min:0','deductions'=>'sometimes|numeric|min:0','overtime_pay'=>'sometimes|numeric|min:0','tax'=>'sometimes|numeric|min:0','status'=>'sometimes|in:draft,approved,paid,cancelled','payment_date'=>'nullable|date','details'=>'nullable|array']);
        $merged=array_merge($payroll->toArray(),$data);
        $data['net_salary']=$merged['base_salary']+$merged['allowances']+$merged['overtime_pay']-$merged['deductions']-$merged['tax'];
        $payroll->update($data);return $payroll->load('employee');
    }
    public function destroy(Payroll $payroll){$payroll->delete();return response()->noContent();}
}
