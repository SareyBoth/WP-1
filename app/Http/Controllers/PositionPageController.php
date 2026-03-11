<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Position;
use Illuminate\Http\Request;

class PositionPageController extends Controller
{
    public function index()
    {
        $positions = Position::with('department')->latest()->paginate(10);
        return view('positions.index', compact('positions'));
    }

    public function create()
    {
        $departments = Department::where('status', 'active')->orderBy('name')->get();
        return view('positions.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'position_title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'level' => 'required|string|max:50',
            'department_id' => 'required|exists:departments,id',
            'is_managerial' => 'boolean',
        ]);

        $validated['is_managerial'] = $request->boolean('is_managerial');

        Position::create($validated);

        return redirect()->route('positions.index')->with('success', 'Position created successfully.');
    }

    public function show(Position $position)
    {
        $position->load('department');
        return view('positions.show', compact('position'));
    }

    public function edit(Position $position)
    {
        $departments = Department::where('status', 'active')->orderBy('name')->get();
        return view('positions.edit', compact('position', 'departments'));
    }

    public function update(Request $request, Position $position)
    {
        $validated = $request->validate([
            'position_title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'level' => 'required|string|max:50',
            'department_id' => 'required|exists:departments,id',
            'is_managerial' => 'boolean',
        ]);

        $validated['is_managerial'] = $request->boolean('is_managerial');

        $position->update($validated);

        return redirect()->route('positions.index')->with('success', 'Position updated successfully.');
    }

    public function destroy(Position $position)
    {
        $position->delete();

        return redirect()->route('positions.index')->with('success', 'Position deleted successfully.');
    }
}
