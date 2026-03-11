@extends('adminlte::page')

@section('title', 'Employees')

@section('content_header')
<div class="d-flex justify-content-between align-items-center">
    <h1><i class="fas fa-users mr-2"></i>Employees</h1>
    <a href="{{ route('employees.create') }}" class="btn btn-primary"><i class="fas fa-plus mr-1"></i> New Employee</a>
</div>
@endsection

@section('content')
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    <button type="button" class="close" data-dismiss="alert">&times;</button>
    <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
</div>
@endif
<div class="card card-outline card-primary">
    <div class="card-body p-0">
        <table class="table table-striped table-hover mb-0">
            <thead class="thead-light">
                <tr>
                    <th style="width: 50px;">Photo</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Department</th>
                    <th>Position</th>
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
                        <img src="{{ $emp->photo_url }}" alt="" class="rounded-circle elevation-1" style="width: 36px; height: 36px; object-fit: cover;">
                        @else
                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center text-muted elevation-1" style="width: 36px; height: 36px; font-size: 14px;">
                            <i class="fas fa-user"></i>
                        </div>
                        @endif
                    </td>
                    <td class="font-weight-bold">{{ $emp->full_name }}</td>
                    <td>{{ $emp->email }}</td>
                    <td>{{ $emp->department->name ?? '—' }}</td>
                    <td>{{ $emp->position->position_title ?? '—' }}</td>
                    <td><span class="badge badge-info">{{ \App\Models\Employee::typeOptions()[$emp->type] ?? $emp->type }}</span></td>
                    <td>
                        <span class="badge badge-{{ $emp->status === 'active' ? 'success' : 'secondary' }}">
                            {{ ucfirst($emp->status) }}
                        </span>
                    </td>
                    <td>{{ $emp->hired_at->format('M j, Y') }}</td>
                    <td class="text-right">
                        <a class="btn btn-xs btn-info" href="{{ route('employees.show', $emp) }}" title="View"><i class="fas fa-eye"></i></a>
                        <a class="btn btn-xs btn-warning" href="{{ route('employees.edit', $emp) }}" title="Edit"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('employees.destroy', $emp) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this employee?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-xs btn-danger" type="submit" title="Delete"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center p-4 text-muted">
                        <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                        No employees yet. <a href="{{ route('employees.create') }}">Create one</a>.
                    </td>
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
