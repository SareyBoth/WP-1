@extends('adminlte::page')

@section('title', 'Employee — ' . e($employee->full_name))

@section('content_header')
<h1>Employee Detail</h1>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-2 text-center mb-3 mb-md-0">
                @if($employee->photo_url)
                <img src="{{ $employee->photo_url }}" alt="{{ $employee->full_name }}" class="rounded img-fluid" style="max-height: 140px; object-fit: cover;">
                @else
                <div class="rounded bg-light d-flex align-items-center justify-content-center text-muted mx-auto" style="width: 120px; height: 120px;">
                    <i class="fas fa-user fa-3x"></i>
                </div>
                @endif
            </div>
            <div class="col-md-10">
                <dl class="row mb-0">
                    <dt class="col-sm-3">Full Name</dt>
                    <dd class="col-sm-9">{{ $employee->full_name }}</dd>

                    <dt class="col-sm-3">Email</dt>
                    <dd class="col-sm-9">{{ $employee->email }}</dd>

                    <dt class="col-sm-3">Gender</dt>
                    <dd class="col-sm-9">{{ \App\Models\Employee::genderOptions()[$employee->gender] ?? $employee->gender }}</dd>

                    <dt class="col-sm-3">Date of Birth</dt>
                    <dd class="col-sm-9">{{ $employee->dob->format('M j, Y') }}</dd>

                    <dt class="col-sm-3">National ID</dt>
                    <dd class="col-sm-9">{{ $employee->national_id ?: '—' }}</dd>

                    <dt class="col-sm-3">Phone</dt>
                    <dd class="col-sm-9">{{ $employee->phone_number ?: '—' }}</dd>

                    <dt class="col-sm-3">Address</dt>
                    <dd class="col-sm-9">{{ $employee->address ?: '—' }}</dd>

                    <dt class="col-sm-3">Hire Date</dt>
                    <dd class="col-sm-9">{{ $employee->hired_at->format('M j, Y') }}</dd>

                    <dt class="col-sm-3">Type</dt>
                    <dd class="col-sm-9">{{ \App\Models\Employee::typeOptions()[$employee->type] ?? $employee->type }}</dd>

                    <dt class="col-sm-3">Status</dt>
                    <dd class="col-sm-9">
                        <span class="badge badge-{{ $employee->status === 'active' ? 'success' : 'secondary' }}">
                            {{ ucfirst($employee->status) }}
                        </span>
                    </dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="card-footer">
        <a href="{{ route('employees.edit', $employee) }}" class="btn btn-warning mr-2">Edit</a>
        <a href="{{ route('employees.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>
@endsection