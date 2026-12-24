<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index() { return Department::withCount('employees')->orderBy('name')->paginate(25); }
    public function store(Request $request)
    {
        $data=$request->validate(['name'=>'required|string|max:255','code'=>'required|string|max:20|unique:departments,code','description'=>'nullable|string','manager_id'=>'nullable|integer','is_active'=>'boolean']);
        return response()->json(Department::create($data),201);
    }
    public function show(Department $department) { return $department->loadCount('employees'); }
    public function update(Request $request, Department $department)
    {
        $data=$request->validate(['name'=>'sometimes|string|max:255','code'=>'sometimes|string|max:20|unique:departments,code,'.$department->id,'description'=>'nullable|string','manager_id'=>'nullable|integer','is_active'=>'boolean']);
        $department->update($data); return $department;
    }
    public function destroy(Department $department) { $department->delete(); return response()->noContent(); }
}
