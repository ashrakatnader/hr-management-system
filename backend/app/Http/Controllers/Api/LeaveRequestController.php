<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;

class LeaveRequestController extends Controller
{
    public function index(Request $request)
    {
        $query=LeaveRequest::with(['employee.department','approver']);
        if($request->filled('employee_id'))$query->where('employee_id',$request->employee_id);
        if($request->filled('status'))$query->where('status',$request->status);
        return $query->latest()->paginate(25);
    }
    public function store(Request $request)
    {
        $data=$request->validate(['employee_id'=>'required|exists:employees,id','leave_type'=>'required|in:annual,sick,unpaid,maternity,paternity,other','start_date'=>'required|date','end_date'=>'required|date|after_or_equal:start_date','days'=>'required|numeric|min:0.5','reason'=>'nullable|string']);
        return response()->json(LeaveRequest::create($data),201);
    }
    public function show(LeaveRequest $leaveRequest){return $leaveRequest->load(['employee.department','approver']);}
    public function updateStatus(Request $request, LeaveRequest $leaveRequest)
    {
        $data=$request->validate(['status'=>'required|in:approved,rejected,cancelled','rejection_reason'=>'nullable|string']);
        $leaveRequest->update(['status'=>$data['status'],'approved_by'=>$request->user()->id,'approved_at'=>now(),'rejection_reason'=>$data['rejection_reason']??null]);
        return $leaveRequest->load(['employee','approver']);
    }
    public function destroy(LeaveRequest $leaveRequest){$leaveRequest->delete();return response()->noContent();}
}
