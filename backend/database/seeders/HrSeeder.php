<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Payroll;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class HrSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@hr.local'],
            ['name' => 'System Administrator', 'password' => Hash::make('password'), 'role' => 'admin', 'is_active' => true]
        );

        $departments = collect([
            ['name' => 'Human Resources', 'code' => 'HR', 'description' => 'People and workplace operations'],
            ['name' => 'Engineering', 'code' => 'ENG', 'description' => 'Product engineering'],
            ['name' => 'Finance', 'code' => 'FIN', 'description' => 'Financial operations'],
        ])->map(fn ($department) => Department::updateOrCreate(['code' => $department['code']], $department));

        $employee = Employee::updateOrCreate(
            ['employee_number' => 'EMP-0001'],
            [
                'first_name' => 'Admin',
                'last_name' => 'User',
                'email' => 'admin@hr.local',
                'department_id' => $departments->first()->id,
                'job_title' => 'HR Administrator',
                'employment_type' => 'full_time',
                'status' => 'active',
                'hire_date' => '2026-01-01',
                'base_salary' => 50000,
            ]
        );

        $admin->update(['employee_id' => $employee->id]);

        foreach ([
            ['Ahmed', 'Hassan', 'EMP-0002', 'ahmed@hr.local', 'Engineering', 'Backend Developer', 28000],
            ['Sara', 'Mohamed', 'EMP-0003', 'sara@hr.local', 'Finance', 'Accountant', 24000],
            ['Omar', 'Ali', 'EMP-0004', 'omar@hr.local', 'Human Resources', 'Recruitment Specialist', 22000],
        ] as [$first, $last, $number, $email, $departmentName, $title, $salary]) {
            $department = Department::where('name', $departmentName)->first();
            Employee::updateOrCreate(
                ['employee_number' => $number],
                [
                    'first_name' => $first,
                    'last_name' => $last,
                    'email' => $email,
                    'department_id' => $department?->id,
                    'job_title' => $title,
                    'employment_type' => 'full_time',
                    'status' => 'active',
                    'hire_date' => '2026-02-01',
                    'base_salary' => $salary,
                ]
            );
        }

        $employees = Employee::where('status', 'active')->get();
        foreach ($employees as $employee) {
            Attendance::updateOrCreate(
                ['employee_id' => $employee->id, 'date' => now()->toDateString()],
                [
                    'check_in' => now()->copy()->setTime(8 + ($employee->id % 2), 15),
                    'check_out' => null,
                    'status' => $employee->id % 3 === 0 ? 'late' : 'present',
                    'check_in_location' => 'Head Office',
                ]
            );

            Payroll::updateOrCreate(
                ['employee_id' => $employee->id, 'year' => now()->year, 'month' => now()->month],
                [
                    'base_salary' => $employee->base_salary,
                    'allowances' => 1500,
                    'deductions' => 500,
                    'overtime_pay' => 0,
                    'tax' => $employee->base_salary * 0.05,
                    'net_salary' => $employee->base_salary + 1500 - 500 - ($employee->base_salary * 0.05),
                    'status' => 'draft',
                ]
            );
        }

        $leaveEmployee = $employees->skip(1)->first();
        if ($leaveEmployee) {
            LeaveRequest::firstOrCreate(
                ['employee_id' => $leaveEmployee->id, 'start_date' => now()->copy()->addDays(3)->toDateString()],
                [
                    'leave_type' => 'annual',
                    'end_date' => now()->copy()->addDays(5)->toDateString(),
                    'days' => 3,
                    'reason' => 'Family vacation',
                    'status' => 'pending',
                ]
            );
        }
    }
}
