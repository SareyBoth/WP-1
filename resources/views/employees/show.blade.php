@extends('adminlte::page')

@section('title', 'Employee — ' . e($employee->full_name))

@section('content_header')
<h1><i class="fas fa-user mr-2"></i>Employee Detail</h1>
@endsection

@section('content')
<div class="card card-outline card-primary">
    <div class="card-body">
        <div class="row">
            <div class="col-md-3 text-center mb-3 mb-md-0">
                @if($employee->photo_url)
                <img src="{{ $employee->photo_url }}" alt="{{ $employee->full_name }}" class="rounded-circle elevation-2 img-fluid" style="width: 150px; height: 150px; object-fit: cover;">
                @else
                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center text-muted mx-auto elevation-2" style="width: 150px; height: 150px;">
                    <i class="fas fa-user fa-4x"></i>
                </div>
                @endif
                <h4 class="mt-3 mb-1">{{ $employee->full_name }}</h4>
                <span class="badge badge-{{ $employee->status === 'active' ? 'success' : 'secondary' }} px-3 py-1">
                    {{ ucfirst($employee->status) }}
                </span>
            </div>
            <div class="col-md-9">
                <dl class="row mb-0">
                    <dt class="col-sm-3">Email</dt>
                    <dd class="col-sm-9"><a href="mailto:{{ $employee->email }}">{{ $employee->email }}</a></dd>

                    <dt class="col-sm-3">Gender</dt>
                    <dd class="col-sm-9">{{ \App\Models\Employee::genderOptions()[$employee->gender] ?? $employee->gender }}</dd>

                    <dt class="col-sm-3">Date of Birth</dt>
                    <dd class="col-sm-9">{{ $employee->dob->format('M j, Y') }}</dd>

                    <dt class="col-sm-3">National ID</dt>
                    <dd class="col-sm-9">{{ $employee->national_id ?: '—' }}</dd>

                    <dt class="col-sm-3">Phone</dt>
                    <dd class="col-sm-9">{{ $employee->phone_number ?: '—' }}</dd>

                    <dt class="col-sm-3">Department</dt>
                    <dd class="col-sm-9">{{ $employee->department->name ?? '—' }}</dd>

                    <dt class="col-sm-3">Position</dt>
                    <dd class="col-sm-9">{{ $employee->position->position_title ?? '—' }}</dd>

                    <dt class="col-sm-3">Type</dt>
                    <dd class="col-sm-9"><span class="badge badge-info">{{ \App\Models\Employee::typeOptions()[$employee->type] ?? $employee->type }}</span></dd>

                    <dt class="col-sm-3">Hire Date</dt>
                    <dd class="col-sm-9">{{ $employee->hired_at->format('M j, Y') }}</dd>

                    <dt class="col-sm-3">Address</dt>
                    <dd class="col-sm-9">{{ $employee->address ?: '—' }}</dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="card-footer">
        <a href="{{ route('employees.edit', $employee) }}" class="btn btn-warning mr-2"><i class="fas fa-edit mr-1"></i> Edit</a>
        <a href="{{ route('employees.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left mr-1"></i> Back</a>
    </div>
</div>
@endsection
