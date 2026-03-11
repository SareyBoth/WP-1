@extends('adminlte::page')

@section('title', 'Departments')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-building mr-2"></i>Departments</h1>
        <a href="{{ route('departments.create') }}" class="btn btn-primary"><i class="fas fa-plus mr-1"></i> New Department</a>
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
                        <th>Name</th>
                        <th>Code</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($departments as $dept)
                        <tr>
                            <td>{{ $dept->id }}</td>
                            <td class="font-weight-bold">{{ $dept->name }}</td>
                            <td><span class="badge badge-light border">{{ $dept->code }}</span></td>
                            <td>
                                <span class="badge badge-{{ $dept->status === 'active' ? 'success' : 'secondary' }}">
                                    {{ ucfirst($dept->status) }}
                                </span>
                            </td>
                            <td>{{ $dept->created_at->format('M j, Y') }}</td>
                            <td class="text-right">
                                <a class="btn btn-xs btn-info" href="{{ route('departments.show', $dept) }}" title="View"><i class="fas fa-eye"></i></a>
                                <a class="btn btn-xs btn-warning" href="{{ route('departments.edit', $dept) }}" title="Edit"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('departments.destroy', $dept) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this department?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-xs btn-danger" type="submit" title="Delete"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center p-4 text-muted">
                                <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                                No departments yet. <a href="{{ route('departments.create') }}">Create one</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($departments->hasPages())
            <div class="card-footer">
                {{ $departments->links() }}
            </div>
        @endif
    </div>
@endsection
