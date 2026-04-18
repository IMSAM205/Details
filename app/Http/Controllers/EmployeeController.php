<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\Role;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::with(['department', 'role'])->latest()->get();
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        $departments = Department::where('status', 'active')->get();
        $roles = Role::all();
        return view('employees.create', compact('departments', 'roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email',
            'gender' => 'required|in:male,female,other',
            'dob' => 'nullable|date',
            'joining_date' => 'required|date',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'national_id' => 'nullable|string|max:50',
            'bank_account_number' => 'nullable|string|max:100',
            'emergency_contact' => 'nullable|string|max:255',
            'department_id' => 'required|exists:departments,id',
            'role_id' => 'required|exists:roles,id',
            'status' => 'required|in:active,inactive,terminated',
            'photo' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('employees', 'public');
        }

        Employee::create($validated);
        return redirect()->route('employees.index')->with('success', 'Employee registered with full details!');
    }

    public function show(Employee $employee)
    {
        $employee->load(['department', 'role', 'fingerprints', 'attendances' => function($q) {
            $q->latest('date')->take(10);
        }]);
        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $departments = Department::where('status', 'active')->get();
        $roles = Role::all();
        return view('employees.edit', compact('employee', 'departments', 'roles'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email,' . $employee->id,
            'gender' => 'required|in:male,female,other',
            'dob' => 'nullable|date',
            'joining_date' => 'required|date',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'national_id' => 'nullable|string|max:50',
            'bank_account_number' => 'nullable|string|max:100',
            'emergency_contact' => 'nullable|string|max:255',
            'department_id' => 'required|exists:departments,id',
            'role_id' => 'required|exists:roles,id',
            'status' => 'required|in:active,inactive,terminated',
            'photo' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('employees', 'public');
        }

        $employee->update($validated);
        return redirect()->route('employees.index')->with('success', 'Employee file updated.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully.');
    }
}
