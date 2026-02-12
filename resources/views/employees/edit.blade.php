@extends('adminlte::page')

@section('title', 'Edit Employee — ' . e($employee->full_name))

@section('content_header')
<h1>Edit Employee</h1>
@endsection

@section('content')
@if($errors->any())
<div class="alert alert-danger">
    <strong>Please fix the errors below.</strong>
    <ul class="mb-0 mt-2">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="POST" action="{{ route('employees.update', $employee) }}" enctype="multipart/form-data" novalidate>
    @csrf
    @method('PUT')
    <div class="card card-primary">
        <div class="card-body">
            @include('employees.partials.form', ['employee' => $employee])
        </div>
        <div class="card-footer">
            <button class="btn btn-primary mr-2" type="submit">Update</button>
            <a href="{{ route('employees.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </div>
</form>
@endsection
