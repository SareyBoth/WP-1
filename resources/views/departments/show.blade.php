@extends('adminlte::page')

@section('title', 'Department — ' . e($department->name))

@section('content_header')
    <h1>Department Detail</h1>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Name</dt>
                <dd class="col-sm-9">{{ $department->name }}</dd>

                <dt class="col-sm-3">Code</dt>
                <dd class="col-sm-9">{{ $department->code }}</dd>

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
            </dl>
        </div>
        <div class="card-footer">
            <a href="{{ route('departments.edit', $department) }}" class="btn btn-warning mr-2">Edit</a>
            <a href="{{ route('departments.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
@endsection
