@extends('adminlte::page')

@section('title', 'Edit Position — ' . e($position->position_title))

@section('content_header')
    <h1><i class="fas fa-briefcase mr-2"></i>Edit Position</h1>
@endsection

@section('content')
    @if($errors->any())
        <div class="alert alert-danger">
            <strong><i class="fas fa-exclamation-triangle mr-1"></i> Please fix the errors below.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('positions.update', $position) }}" novalidate>
        @csrf
        @method('PUT')
        <div class="card card-primary card-outline">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="position_title">Position Title <span class="text-danger">*</span></label>
                            <input type="text" name="position_title" id="position_title" value="{{ old('position_title', $position->position_title) }}" class="form-control @error('position_title') is-invalid @enderror" required>
                            @error('position_title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="level">Level <span class="text-danger">*</span></label>
                            <select name="level" id="level" class="form-control @error('level') is-invalid @enderror" required>
                                <option value="">Select a level</option>
                                @foreach(['Junior', 'Mid', 'Senior', 'Lead', 'Manager', 'Director', 'Executive'] as $lvl)
                                    <option value="{{ $lvl }}" {{ old('level', $position->level) === $lvl ? 'selected' : '' }}>{{ $lvl }}</option>
                                @endforeach
                            </select>
                            @error('level')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="department_id">Department <span class="text-danger">*</span></label>
                            <select name="department_id" id="department_id" class="form-control @error('department_id') is-invalid @enderror" required>
                                <option value="">Select a department</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ (string) old('department_id', $position->department_id) === (string) $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                @endforeach
                            </select>
                            @error('department_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="is_managerial">Managerial Position</label>
                            <div class="custom-control custom-switch mt-2">
                                <input type="hidden" name="is_managerial" value="0">
                                <input type="checkbox" class="custom-control-input" id="is_managerial" name="is_managerial" value="1" {{ old('is_managerial', $position->is_managerial) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="is_managerial">This is a managerial position</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $position->description) }}</textarea>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="card-footer">
                <button class="btn btn-primary mr-2" type="submit"><i class="fas fa-save mr-1"></i> Update</button>
                <a href="{{ route('positions.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </div>
    </form>
@endsection
