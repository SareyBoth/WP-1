@extends('adminlte::page')

@section('title', 'Position — ' . e($position->position_title))

@section('content_header')
    <h1><i class="fas fa-briefcase mr-2"></i>Position Detail</h1>
@endsection

@section('content')
    <div class="card card-outline card-primary">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Title</dt>
                <dd class="col-sm-9">{{ $position->position_title }}</dd>

                <dt class="col-sm-3">Level</dt>
                <dd class="col-sm-9"><span class="badge badge-info">{{ $position->level }}</span></dd>

                <dt class="col-sm-3">Department</dt>
                <dd class="col-sm-9">{{ $position->department?->name ?? '—' }}</dd>

                <dt class="col-sm-3">Managerial</dt>
                <dd class="col-sm-9">
                    <span class="badge badge-{{ $position->is_managerial ? 'success' : 'secondary' }}">
                        {{ $position->is_managerial ? 'Yes' : 'No' }}
                    </span>
                </dd>

                <dt class="col-sm-3">Description</dt>
                <dd class="col-sm-9">{{ $position->description ?: '—' }}</dd>

                <dt class="col-sm-3">Created</dt>
                <dd class="col-sm-9">{{ $position->created_at->format('M j, Y H:i') }}</dd>
            </dl>
        </div>
        <div class="card-footer">
            <a href="{{ route('positions.edit', $position) }}" class="btn btn-warning mr-2"><i class="fas fa-edit mr-1"></i> Edit</a>
            <a href="{{ route('positions.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left mr-1"></i> Back</a>
        </div>
    </div>
@endsection
