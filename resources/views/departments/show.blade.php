@extends('adminlte::page')

@section('title', 'Department — ' . e($department->name))

@section('content_header')
    <h1><i class="fas fa-building mr-2"></i>Department Detail</h1>
@endsection

@section('content')
    <div class="card card-outline card-primary">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Name</dt>
                <dd class="col-sm-9 font-weight-bold">{{ $department->name }}</dd>

                <dt class="col-sm-3">Code</dt>
                <dd class="col-sm-9"><span class="badge badge-light border px-2">{{ $department->code }}</span></dd>

                <dt class="col-sm-3">Status</dt>
                <dd class="col-sm-9">
                    <span class="badge badge-{{ $department->status === 'active' ? 'success' : 'secondary' }}">
                        {{ ucfirst($department->status) }}
                    </span>
                </dd>

                <dt class="col-sm-3">Description</dt>
                <dd class="col-sm-9">{{ $department->description ?: '—' }}</dd>

                <dt class="col-sm-3">Created</dt>
                <dd class="col-sm-9">{{ $department->created_at->format('M j, Y H:i') }}</dd>

                <dt class="col-sm-3">Positions</dt>
                <dd class="col-sm-9"><span class="badge badge-info">{{ $department->positions_count ?? 0 }}</span></dd>
            </dl>
        </div>
        <div class="card-footer">
            <a href="{{ route('departments.edit', $department) }}" class="btn btn-warning mr-2"><i class="fas fa-edit mr-1"></i> Edit</a>
            <a href="{{ route('departments.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left mr-1"></i> Back</a>
        </div>
    </div>
@endsection
