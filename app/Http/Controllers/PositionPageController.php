<?php

namespace App\Http\Controllers;

use App\Models\Position;

class PositionPageController extends Controller
{
    public function index()
    {
        $positions = Position::with('department')->latest()->get();
        return view('positions.index', compact('positions'));
    }

    public function show($id)
    {
        $position = Position::findOrFail($id);
        return view('positions.show', compact('position'));
    }
}
