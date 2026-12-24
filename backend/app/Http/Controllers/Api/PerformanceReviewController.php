<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PerformanceReview;
use Illuminate\Http\Request;

class PerformanceReviewController extends Controller
{
    public function index(Request $request)
    {
        $query=PerformanceReview::with(['employee.department','reviewer']);
        if($request->filled('employee_id'))$query->where('employee_id',$request->employee_id);
        if($request->filled('status'))$query->where('status',$request->status);
        return $query->latest()->paginate(25);
    }
    public function store(Request $request)
    {
        $data=$request->validate(['employee_id'=>'required|exists:employees,id','period'=>'required|string|max:100','rating'=>'nullable|integer|min:1|max:5','strengths'=>'nullable|string','areas_for_improvement'=>'nullable|string','goals'=>'nullable|string','status'=>'sometimes|in:draft,submitted,acknowledged']);
        $data['reviewer_id']=$request->user()->id;
        return response()->json(PerformanceReview::create($data),201);
    }
    public function show(PerformanceReview $performanceReview){return $performanceReview->load(['employee.department','reviewer']);}
    public function update(Request $request, PerformanceReview $performanceReview)
    {
        $data=$request->validate(['period'=>'sometimes|string|max:100','rating'=>'nullable|integer|min:1|max:5','strengths'=>'nullable|string','areas_for_improvement'=>'nullable|string','goals'=>'nullable|string','status'=>'sometimes|in:draft,submitted,acknowledged']);
        $performanceReview->update($data);return $performanceReview->load(['employee','reviewer']);
    }
    public function destroy(PerformanceReview $performanceReview){$performanceReview->delete();return response()->noContent();}
}
