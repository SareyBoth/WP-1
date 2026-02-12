<?php

namespace App\Http\Controllers;

use App\Models\Position;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    // GET all
    public function index()
    {
        return response()->json(Position::latest()->get(), 200);
    }

    // POST create
    public function store(Request $request)
    {
        $validated = $request->validate([
            'position_title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'level' => 'required|string|max:50',
            'department_id' => 'required|integer|exists:departments,id',
            'is_managerial' => 'boolean'
        ]);

        $position = Position::create($validated);

        return response()->json($position, 201);
    }

    // GET by ID
    public function show($id)
    {
        $position = Position::find($id);

        if (!$position) {
            return response()->json([
                'message' => 'Position not found'
            ], 404);
        }

        return response()->json($position, 200);
    }

    // PUT update
    public function update(Request $request, $id)
    {
        $position = Position::findOrFail($id);

        $validated = $request->validate([
            'position_title' => 'sometimes|string|max:255',
            'description' => 'sometimes|nullable|string',
            'level' => 'sometimes|string|max:50',
            'department_id' => 'sometimes|integer|exists:departments,id',
            'is_managerial' => 'sometimes|boolean'
        ]);

        $position->update($validated);

        return response()->json($position, 200);
    }

    // DELETE
    public function destroy($id)
    {
        $position = Position::find($id);

        if (!$position) {
            return response()->json([
                'message' => 'Position not found'
            ], 404);
        }

        $position->delete();

        return response()->json([
            'message' => 'Position deleted successfully'
        ], 200);
    }
}
