<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalEmployees' => Employee::count(),
            'totalDepartments' => Department::count(),
            'totalPositions' => Position::count(),
            'activeEmployees' => Employee::where('status', 'active')->count(),
            'inactiveEmployees' => Employee::where('status', 'inactive')->count(),
            'recentEmployees' => Employee::with('department')->latest()->take(5)->get(),
        ]);
    }
}
