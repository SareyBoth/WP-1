@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Position Detail</h2>

        <p><strong>Title:</strong> {{ $position->position_title }}</p>
        <p><strong>Description:</strong> {{ $position->description }}</p>
        <p><strong>Level:</strong> {{ $position->level }}</p>
        <p><strong>Department ID:</strong> {{ $position->department_id }}</p>
        <p><strong>Managerial:</strong> {{ $position->is_managerial ? 'Yes' : 'No' }}</p>
        <p><strong>Created At:</strong> {{ $position->created_at }}</p>

        <a href="{{ url('/positions') }}">Back</a>
    </div>
@endsection
