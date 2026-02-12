@extends('adminlte::page')

@section('title', 'Employees')

@section('content_header')
<div class="d-flex justify-content-between align-items-center">
    <h1>Employees</h1>
    <a href="{{ route('employees.create') }}" class="btn btn-primary">New Employee</a>
</div>
@endsection

@section('content')
@if(session('success'))
<div class="alert alert-success alert-dismissible">
    <button type="button" class="close" data-dismiss="alert">&times;</button>
    {{ session('success') }}
</div>
@endif
<div class="card">
    <div class="card-body p-0">
        <table class="table table-striped table-hover mb-0">
            <thead>
                <tr>
                    <th style="width: 50px;">Photo</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Hired</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $emp)
                <tr>
                    <td>
                        @if($emp->photo_url)
                        <img src="{{ $emp->photo_url }}" alt="" class="rounded" style="width: 36px; height: 36px; object-fit: cover;">
                        @else
                        <div class="rounded bg-light d-flex align-items-center justify-content-center text-muted" style="width: 36px; height: 36px; font-size: 14px;">
                            <i class="fas fa-user"></i>
                        </div>
                        @endif
                    </td>
                    <td>{{ $emp->full_name }}</td>
                    <td>{{ $emp->email }}</td>
                    <td>{{ \App\Models\Employee::typeOptions()[$emp->type] ?? $emp->type }}</td>
                    <td>
                        <span class="badge badge-{{ $emp->status === 'active' ? 'success' : 'secondary' }}">
                            {{ ucfirst($emp->status) }}
                        </span>
                    </td>
                    <td>{{ $emp->hired_at->format('M j, Y') }}</td>
                    <td class="text-right">
                        <a class="btn btn-sm btn-info" href="{{ route('employees.show', $emp) }}">View</a>
                        <a class="btn btn-sm btn-warning" href="{{ route('employees.edit', $emp) }}">Edit</a>
                        <form action="{{ route('employees.destroy', $emp) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this employee?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center p-4 text-muted">No employees yet. <a href="{{ route('employees.create') }}">Create one</a>.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($employees->hasPages())
    <div class="card-footer">
        {{ $employees->links() }}
    </div>
    @endif
</div>
@endsection