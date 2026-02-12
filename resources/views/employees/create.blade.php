@extends('adminlte::page')

@section('title', 'Create Employee')

@section('content_header')
<h1>Create Employee</h1>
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

<form method="POST" action="{{ route('employees.store') }}" enctype="multipart/form-data" novalidate>
    @csrf
    <div class="card card-primary">
        <div class="card-body">
            @include('employees.partials.form')
        </div>
        <div class="card-footer">
            <button class="btn btn-primary mr-2" type="submit">Save</button>
            <a href="{{ route('employees.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </div>
</form>
@endsection
