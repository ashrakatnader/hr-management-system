<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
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
    }
}
