@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1><i class="fas fa-tachometer-alt mr-2"></i>Dashboard</h1>
@endsection

@section('content')
    {{-- Stats Row --}}
    <div class="row">
        <div class="col-lg-4 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $totalEmployees ?? 0 }}</h3>
                    <p>Total Employees</p>
                </div>
                <div class="icon"><i class="fas fa-users"></i></div>
                <a href="{{ route('employees.index') }}" class="small-box-footer">
                    View All <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-4 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $totalDepartments ?? 0 }}</h3>
                    <p>Departments</p>
                </div>
                <div class="icon"><i class="fas fa-building"></i></div>
                <a href="{{ route('departments.index') }}" class="small-box-footer">
                    View All <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-4 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $totalPositions ?? 0 }}</h3>
                    <p>Positions</p>
                </div>
                <div class="icon"><i class="fas fa-briefcase"></i></div>
                <a href="{{ route('positions.index') }}" class="small-box-footer">
                    View All <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Active vs Inactive Employees --}}
        <div class="col-lg-6">
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-chart-pie mr-2"></i>Employee Status</h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-around text-center">
                        <div>
                            <h4 class="text-success font-weight-bold">{{ $activeEmployees ?? 0 }}</h4>
                            <span class="badge badge-success px-3 py-2">Active</span>
                        </div>
                        <div>
                            <h4 class="text-secondary font-weight-bold">{{ $inactiveEmployees ?? 0 }}</h4>
                            <span class="badge badge-secondary px-3 py-2">Inactive</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent Employees --}}
        <div class="col-lg-6">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-clock mr-2"></i>Recently Added Employees</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped table-sm mb-0">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Department</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(($recentEmployees ?? []) as $emp)
                                <tr>
                                    <td>{{ $emp->full_name }}</td>
                                    <td>{{ $emp->department->name ?? '—' }}</td>
                                    <td>{{ $emp->created_at->format('M j, Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted p-3">No employees yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
