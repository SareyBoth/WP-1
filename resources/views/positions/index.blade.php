@php
use Illuminate\Support\Str;
@endphp
@extends('adminlte::page')

@section('title', 'Positions')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Positions</h1>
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
                        <td>{{ $position->position_title }}</td>
                        <td class="text-muted">
                            {{ Str::limit($position->description, 50) }}
                        </td>
                        <td>{{ $position->level }}</td>
                        <td>{{ $position->department?->name ?? '—' }}</td>
                        <td>
                        <span class="badge badge-{{ $position->is_managerial ? 'success' : 'secondary' }}">
                            {{ $position->is_managerial ? 'Yes' : 'No' }}
                        </span>
                        </td>
                        <td>{{ $position->created_at->format('M j, Y') }}</td>
                        <td class="text-right">

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center p-4 text-muted">
                            No positions found.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

{{--        @if($positions->hasPages())--}}
{{--            <div class="card-footer">--}}
{{--                {{ $positions->links() }}--}}
{{--            </div>--}}
{{--        @endif--}}
    </div>
@endsection
