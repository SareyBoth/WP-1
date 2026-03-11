@php use Illuminate\Support\Str; @endphp
@extends('adminlte::page')

@section('title', 'Positions')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-briefcase mr-2"></i>Positions</h1>
        <a href="{{ route('positions.create') }}" class="btn btn-primary">
            <i class="fas fa-plus mr-1"></i> New Position
        </a>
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
                        <th>#</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Level</th>
                        <th>Department</th>
                        <th>Managerial</th>
                        <th>Created</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($positions as $position)
                        <tr>
                            <td>{{ $position->id }}</td>
                            <td class="font-weight-bold">{{ $position->position_title }}</td>
                            <td class="text-muted">{{ Str::limit($position->description, 40) ?: '—' }}</td>
                            <td><span class="badge badge-info">{{ $position->level }}</span></td>
                            <td>{{ $position->department?->name ?? '—' }}</td>
                            <td>
                                <span class="badge badge-{{ $position->is_managerial ? 'success' : 'secondary' }}">
                                    {{ $position->is_managerial ? 'Yes' : 'No' }}
                                </span>
                            </td>
                            <td>{{ $position->created_at->format('M j, Y') }}</td>
                            <td class="text-right">
                                <a class="btn btn-xs btn-info" href="{{ route('positions.show', $position) }}" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a class="btn btn-xs btn-warning" href="{{ route('positions.edit', $position) }}" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('positions.destroy', $position) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this position?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-xs btn-danger" type="submit" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center p-4 text-muted">
                                <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                                No positions found. <a href="{{ route('positions.create') }}">Create one</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($positions->hasPages())
            <div class="card-footer">
                {{ $positions->links() }}
            </div>
        @endif
    </div>
@endsection
