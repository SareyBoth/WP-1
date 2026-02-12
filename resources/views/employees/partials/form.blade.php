@php
$employee = $employee ?? null;
$isEdit = (bool) $employee;
@endphp

@once
@push('css')
<style>
    .photo-preview {
        width: 140px;
        height: 140px;
        border: 1px dashed #cbd5e0;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 0.5rem;
        overflow: hidden;
    }
    .photo-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .photo-placeholder {
        color: #6c757d;
        font-size: 13px;
        line-height: 1.35;
    }
    .photo-preview.is-invalid {
        border-color: #dc3545;
        background: #fff5f5;
    }
</style>
@endpush
@endonce

<div class="form-group">
    <label for="photo">Profile Photo</label>
    <div class="d-flex align-items-center flex-wrap">
        <div id="photo-preview" class="photo-preview d-flex align-items-center justify-content-center mb-3 mb-sm-0" data-initial="{{ $isEdit && $employee->photo_url ? $employee->photo_url : '' }}">
            <div class="photo-placeholder text-center w-100">
                <i class="fas fa-user-circle fa-2x d-block mb-1"></i>
                <span class="d-block">Drop or select an image</span>
                <small class="text-muted">Up to 2MB, JPG/PNG/GIF</small>
            </div>
        </div>
        <div class="ml-sm-3 flex-fill" style="min-width: 220px;">
            <input type="file" name="photo" id="photo" accept="image/jpeg,image/jpg,image/png,image/gif" class="form-control-file @error('photo') is-invalid @enderror">
            <small class="form-text text-muted">Optional. JPEG, PNG or GIF, max 2MB.</small>
            @error('photo')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="first_name">First Name</label>
            <input type="text" name="first_name" id="first_name" value="{{ old('first_name', $employee?->first_name) }}" class="form-control @error('first_name') is-invalid @enderror" required>
            @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label for="last_name">Last Name</label>
            <input type="text" name="last_name" id="last_name" value="{{ old('last_name', $employee?->last_name) }}" class="form-control @error('last_name') is-invalid @enderror" required>
            @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="gender">Gender</label>
            <select name="gender" id="gender" class="form-control @error('gender') is-invalid @enderror" required>
                @foreach(\App\Models\Employee::genderOptions() as $v => $l)
                <option value="{{ $v }}" {{ old('gender', $employee?->gender) === $v ? 'selected' : '' }}>{{ $l }}</option>
                @endforeach
            </select>
            @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label for="dob">Date of Birth</label>
            <input type="date" name="dob" id="dob" value="{{ old('dob', $employee?->dob?->format('Y-m-d')) }}" class="form-control @error('dob') is-invalid @enderror" required>
            @error('dob')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="national_id">National ID</label>
            <input type="text" name="national_id" id="national_id" value="{{ old('national_id', $employee?->national_id) }}" class="form-control @error('national_id') is-invalid @enderror" maxlength="50">
            @error('national_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email', $employee?->email) }}" class="form-control @error('email') is-invalid @enderror" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="phone_number">Phone Number</label>
            <input type="text" name="phone_number" id="phone_number" value="{{ old('phone_number', $employee?->phone_number) }}" class="form-control @error('phone_number') is-invalid @enderror" maxlength="30">
            @error('phone_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label for="hired_at">Hire Date</label>
            <input type="date" name="hired_at" id="hired_at" value="{{ old('hired_at', $employee?->hired_at?->format('Y-m-d')) }}" class="form-control @error('hired_at') is-invalid @enderror" required>
            @error('hired_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="type">Type</label>
            <select name="type" id="type" class="form-control @error('type') is-invalid @enderror" required>
                @foreach(\App\Models\Employee::typeOptions() as $v => $l)
                <option value="{{ $v }}" {{ old('type', $employee?->type) === $v ? 'selected' : '' }}>{{ $l }}</option>
                @endforeach
            </select>
            @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label for="status">Status</label>
            <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                <option value="active" {{ old('status', $employee?->status ?? 'active') === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ old('status', $employee?->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="department_id">Department</label>
            <select name="department_id" id="department_id" class="form-control @error('department_id') is-invalid @enderror" required>
                <option value="">Select a department</option>
                @foreach($departments as $department)
                <option value="{{ $department->id }}" {{ (string) old('department_id', $employee?->department_id) === (string) $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
                @endforeach
            </select>
            @error('department_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label for="position_id">Position</label>
            <select name="position_id" id="position_id" class="form-control @error('position_id') is-invalid @enderror" required>
                <option value="">Select a position</option>
                @foreach($positions as $position)
                <option value="{{ $position->id }}" {{ (string) old('position_id', $employee?->position_id) === (string) $position->id ? 'selected' : '' }} data-department-id="{{ $position->department_id }}">
                    {{ $position->position_title }}{{ $position->department?->name ? ' — '.$position->department->name : '' }}
                </option>
                @endforeach
            </select>
            @error('position_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="form-group">
    <label for="address">Address</label>
    <textarea name="address" id="address" rows="3" class="form-control @error('address') is-invalid @enderror">{{ old('address', $employee?->address) }}</textarea>
    @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

@once
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const input = document.getElementById('photo');
        const preview = document.getElementById('photo-preview');
        const form = input ? input.closest('form') : null;
        const departmentSelect = document.getElementById('department_id');
        const positionSelect = document.getElementById('position_id');
        if (!form) return;

        const requiredFields = [
            'first_name', 'last_name', 'gender', 'dob', 'email', 'hired_at',
            'type', 'status', 'department_id', 'position_id'
        ];

        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        const maxBytes = 2 * 1024 * 1024; // 2MB

        const getGroup = (field) => field.closest('.form-group') || field.parentElement;

        function clearError(field) {
            field.classList.remove('is-invalid');
            field.removeAttribute('aria-invalid');
            const group = getGroup(field);
            const feedback = group ? group.querySelector('.client-invalid') : null;
            if (feedback) feedback.remove();
            if (field === input) {
                preview?.classList.remove('is-invalid');
            }
        }

        function setError(field, message) {
            field.classList.add('is-invalid');
            field.setAttribute('aria-invalid', 'true');
            const group = getGroup(field);
            let feedback = group ? group.querySelector('.client-invalid') : null;
            if (!feedback && group) {
                feedback = document.createElement('div');
                feedback.className = 'client-invalid invalid-feedback d-block';
                group.appendChild(feedback);
            }
            if (feedback) {
                feedback.textContent = message;
            }
            if (field === input) {
                preview?.classList.add('is-invalid');
            }
        }

        function renderPlaceholder(message = 'Drop or select an image') {
            if (!preview) return;
            preview.innerHTML = `
                <div class="photo-placeholder text-center w-100">
                    <i class="fas fa-user-circle fa-2x d-block mb-1"></i>
                    <span class="d-block">${message}</span>
                    <small class="text-muted">Up to 2MB, JPG/PNG/GIF</small>
                </div>
            `;
        }

        function renderPreviewFromUrl(url) {
            if (!preview) return;
            preview.innerHTML = '';
            const img = document.createElement('img');
            img.src = url;
            img.alt = 'Profile preview';
            preview.appendChild(img);
        }

        if (preview) {
            const initial = preview.dataset.initial;
            if (initial) {
                renderPreviewFromUrl(initial);
            } else {
                renderPlaceholder();
            }
        }

        function validateFile(file) {
            if (!file) return true;
            if (!allowedTypes.includes(file.type)) {
                setError(input, 'Invalid file type. Please choose JPG, PNG or GIF.');
                renderPlaceholder('Invalid file type');
                return false;
            }
            if (file.size > maxBytes) {
                setError(input, 'File exceeds 2MB.');
                renderPlaceholder('File exceeds 2MB');
                return false;
            }
            clearError(input);
            return true;
        }

        if (input && preview) {
            input.addEventListener('change', function (event) {
                const file = event.target.files && event.target.files[0];
                if (!file) {
                    renderPlaceholder();
                    clearError(input);
                    return;
                }

                if (!validateFile(file)) {
                    input.value = '';
                    return;
                }

                renderPreviewFromUrl(URL.createObjectURL(file));
            });
        }

        if (departmentSelect && positionSelect) {
            const filterPositions = () => {
                const deptId = departmentSelect.value;
                let selectedVisible = false;
                Array.from(positionSelect.options).forEach(option => {
                    if (option.value === '') return;
                    const matches = !deptId || option.dataset.departmentId === deptId;
                    option.hidden = !matches;
                    option.disabled = !matches;
                    if (option.selected && matches) {
                        selectedVisible = true;
                    }
                });
                if (deptId && !selectedVisible) {
                    positionSelect.value = '';
                }
            };

            filterPositions();
            departmentSelect.addEventListener('change', () => {
                clearError(departmentSelect);
                filterPositions();
            });
            positionSelect.addEventListener('change', () => clearError(positionSelect));
        }

        requiredFields.forEach(name => {
            const field = form.querySelector('[name="' + name + '"]');
            if (!field) return;
            field.addEventListener('input', () => clearError(field));
            field.addEventListener('change', () => clearError(field));
        });

        form.addEventListener('submit', function (e) {
            let hasError = false;

            requiredFields.forEach(name => {
                const field = form.querySelector('[name="' + name + '"]');
                if (!field) return;
                const value = (field.value || '').trim();
                if (!value) {
                    setError(field, 'This field is required.');
                    hasError = true;
                }
            });

            if (input && input.files && input.files[0]) {
                if (!validateFile(input.files[0])) {
                    hasError = true;
                }
            }

            if (hasError) {
                e.preventDefault();
                const first = form.querySelector('.is-invalid');
                if (first && typeof first.scrollIntoView === 'function') {
                    first.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });
    });
</script>
@endonce
