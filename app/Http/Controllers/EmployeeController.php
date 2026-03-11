<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Position;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $employees = Employee::with(['department', 'position'])->orderBy('created_at', 'desc')->paginate(10);

        return view('employees.index', ['employees' => $employees]);
    }

    public function create()
    {
        $departments = Department::orderBy('name')->get();
        $positions = Position::with('department')->orderBy('position_title')->get();

        return view('employees.create', compact('departments', 'positions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'gender' => 'required|in:male,female,other',
            'dob' => 'required|date|before:today',
            'national_id' => 'nullable|string|max:50',
            'department_id' => 'required|exists:departments,id',
            'position_id' => 'required|exists:positions,id',
            'email' => 'required|email|unique:employees,email',
            'phone_number' => 'nullable|string|max:30',
            'address' => 'nullable|string',
            'hired_at' => 'required|date',
            'type' => 'required|in:full_time,part_time,contract,intern,temporary',
            'status' => 'required|in:active,inactive',
            'photo' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
        ]);

        $position = Position::find($validated['position_id']);
        if ($position && (int) $position->department_id !== (int) $validated['department_id']) {
            return back()->withErrors(['position_id' => 'Selected position does not belong to the chosen department.'])->withInput();
        }

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('employees', 'public');
        }

        Employee::create($validated);

        return redirect()->route('employees.index')->with('success', 'Employee created successfully.');
    }

    public function show(Employee $employee)
    {
        $employee->load(['department', 'position']);
        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $departments = Department::orderBy('name')->get();
        $positions = Position::with('department')->orderBy('position_title')->get();

        return view('employees.edit', compact('employee', 'departments', 'positions'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'gender' => 'required|in:male,female,other',
            'dob' => 'required|date|before:today',
            'national_id' => 'nullable|string|max:50',
            'department_id' => 'required|exists:departments,id',
            'position_id' => 'required|exists:positions,id',
            'email' => ['required', 'email', Rule::unique('employees', 'email')->ignore($employee->id)],
            'phone_number' => 'nullable|string|max:30',
            'address' => 'nullable|string',
            'hired_at' => 'required|date',
            'type' => 'required|in:full_time,part_time,contract,intern,temporary',
            'status' => 'required|in:active,inactive',
            'photo' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
        ]);

        $position = Position::find($validated['position_id']);
        if ($position && (int) $position->department_id !== (int) $validated['department_id']) {
            return back()->withErrors(['position_id' => 'Selected position does not belong to the chosen department.'])->withInput();
        }

        if ($request->hasFile('photo')) {
            if ($employee->photo) {
                Storage::disk('public')->delete($employee->photo);
            }
            $validated['photo'] = $request->file('photo')->store('employees', 'public');
        }

        $employee->update($validated);

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee)
    {
        if ($employee->photo) {
            Storage::disk('public')->delete($employee->photo);
        }
        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully.');
    }
}
