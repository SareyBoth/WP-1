@extends('adminlte::page')

@section('title', 'Departments')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Departments</h1>
        <a href="{{ route('departments.create') }}" class="btn btn-primary">New</a>
    </div>
@endsection

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                <tr>
                    <th>#</th><th>Name</th><th>Code</th><th>Status</th><th>Created</th><th class="text-right">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse(($departments ?? []) as $dept)
                    <tr>
                        <td>{{ $dept->id }}</td>
                        <td>{{ $dept->name }}</td>
                        <td>{{ $dept->code }}</td>
                        <td>{{ ucfirst($dept->status) }}</td>
                        <td>{{ $dept->created_at->format('Y-m-d') }}</td>
                        <td class="text-right">
                            <a class="btn btn-sm btn-info" href="{{ route('departments.show', $dept) }}">View</a>
                            <a class="btn btn-sm btn-warning" href="{{ route('departments.edit', $dept) }}">Edit</a>
                            <form action="{{ route('departments.destroy', $dept) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center p-3">No data.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            @if(isset($departments))
                {{ $departments->links() }}
            @endif
        </div>
    </div>
@endsection
