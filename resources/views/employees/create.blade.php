@extends('adminlte::page')

@section('title', 'Create Employee')

@section('content_header')
<h1><i class="fas fa-user-plus mr-2"></i>Create Employee</h1>
@endsection

@section('content')
@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show">
    <button type="button" class="close" data-dismiss="alert">&times;</button>
    <strong><i class="fas fa-exclamation-triangle mr-1"></i> Please fix the errors below.</strong>
    <ul class="mb-0 mt-2">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="POST" action="{{ route('employees.store') }}" enctype="multipart/form-data" novalidate>
    @csrf
    <div class="card card-primary card-outline">
        <div class="card-header">
            <h3 class="card-title">Employee Information</h3>
        </div>
        <div class="card-body">
            @include('employees.partials.form')
        </div>
        <div class="card-footer">
            <button class="btn btn-primary mr-2" type="submit"><i class="fas fa-save mr-1"></i> Save</button>
            <a href="{{ route('employees.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </div>
</form>
@endsection
