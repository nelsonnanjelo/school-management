
@extends('layouts.dashboard')

@section('title', 'Edit Student')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.students.index') }}">Students</a>
    </li>
    <li class="breadcrumb-item active">Edit Student</li>
@endsection

@section('content')
<div class="container-fluid">

    {{-- Student Header --}}
    <div class="page-card mb-4">
        <div class="d-flex flex-wrap align-items-center gap-3">
            <img
                src="{{ $student->user->photo_url }}"
                alt="Student Photo"
                class="rounded-circle"
                style="width:75px;height:75px;object-fit:cover;"
            >

            <div class="flex-grow-1">
                <h5 class="fw-bold mb-1">{{ $student->user->name }}</h5>

                <div class="text-muted small">
                    Admission No:
                    <strong>{{ $student->admission_number }}</strong>
                </div>

                <div class="text-muted small">
                    Roll Number: {{ $student->roll_number }}
                </div>
            </div>

            <span class="badge bg-{{ $student->status === 'active' ? 'success' : 'secondary' }} px-3 py-2">
                {{ ucfirst($student->status) }}
            </span>
        </div>
    </div>

    {{-- Edit Form --}}
    <div class="page-card">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold mb-1">Edit Student Details</h5>
                <p class="text-muted small mb-0">
                    Update the student's personal and academic information.
                </p>
            </div>

            <a href="{{ route('dashboard.students.index') }}"
               class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>
        </div>

        {{-- Validation Errors --}}
        <div id="formErrors" class="alert alert-danger d-none" role="alert">
            <strong>Please correct the following errors:</strong>
            <ul id="errorList" class="mb-0 mt-2"></ul>
        </div>

        <form
            id="editStudentForm"
            method="POST"
            action="{{ route('dashboard.students.update', $student) }}"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            {{-- Personal Information --}}
            <div class="mb-4">
                <h6 class="fw-bold text-primary text-uppercase small">
                    <i class="fas fa-user me-2"></i>Personal Information
                </h6>
                <hr>
            </div>

            <div class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">
                        Full Name <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name', $student->user->name) }}"
                        required
                    >

                    <div class="invalid-feedback"></div>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Phone Number</label>

                    <input
                        type="text"
                        name="phone"
                        class="form-control"
                        value="{{ old('phone', $student->user->phone) }}"
                        placeholder="e.g. 0712345678"
                    >

                    <div class="invalid-feedback"></div>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Date of Birth</label>

                    <input
                        type="date"
                        name="date_of_birth"
                        class="form-control"
                        value="{{ old('date_of_birth', $student->user->date_of_birth ? \Carbon\Carbon::parse($student->user->date_of_birth)->format('Y-m-d') : '') }}"
                    >

                    <div class="invalid-feedback"></div>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Gender</label>

                    <select name="gender" class="form-select">
                        <option value="">Select Gender</option>

                        <option value="male" {{ old('gender', $student->user->gender) == 'male' ? 'selected' : '' }}>
                            Male
                        </option>

                        <option value="female" {{ old('gender', $student->user->gender) == 'female' ? 'selected' : '' }}>
                            Female
                        </option>

                        <option value="other" {{ old('gender', $student->user->gender) == 'other' ? 'selected' : '' }}>
                            Other
                        </option>
                    </select>

                    <div class="invalid-feedback"></div>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Blood Group</label>

                    <select name="blood_group" class="form-select">
                        <option value="">Select Blood Group</option>

                        @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg)
                            <option value="{{ $bg }}"
                                {{ old('blood_group', $student->user->blood_group) == $bg ? 'selected' : '' }}>
                                {{ $bg }}
                            </option>
                        @endforeach
                    </select>

                    <div class="invalid-feedback"></div>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Address</label>

                    <input
                        type="text"
                        name="address"
                        class="form-control"
                        value="{{ old('address', $student->user->address) }}"
                        placeholder="Enter residential address"
                    >

                    <div class="invalid-feedback"></div>
                </div>

                {{-- Student Photo --}}
                <div class="col-12">
                    <label class="form-label">Student Photo</label>

                    <div class="d-flex align-items-center gap-3 flex-wrap">

                        <img
                            id="photoPreview"
                            src="{{ $student->user->photo_url }}"
                            alt="Student Photo Preview"
                            class="rounded-circle border"
                            style="width:85px;height:85px;object-fit:cover;"
                        >

                        <div class="flex-grow-1">
                            <input
                                type="file"
                                name="photo"
                                id="photoInput"
                                class="form-control"
                                accept=".jpg,.jpeg,.png"
                            >

                            <small class="text-muted">
                                JPG, JPEG or PNG. Maximum size: 2MB.
                                Leave empty to keep the current photo.
                            </small>

                            <div class="invalid-feedback"></div>
                        </div>

                    </div>
                </div>

            </div>

            {{-- Academic Information --}}
            <div class="mt-5 mb-4">
                <h6 class="fw-bold text-primary text-uppercase small">
                    <i class="fas fa-graduation-cap me-2"></i>Academic Information
                </h6>
                <hr>
            </div>

            <div class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">
                        Class <span class="text-danger">*</span>
                    </label>

                    <select name="class_id" class="form-select" required>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}"
                                {{ old('class_id', $student->class_id) == $class->id ? 'selected' : '' }}>
                                {{ $class->name }}
                            </option>
                        @endforeach
                    </select>

                    <div class="invalid-feedback"></div>
                </div>

                <div class="col-md-4">
                    <label class="form-label">
                        Section <span class="text-danger">*</span>
                    </label>

                    <select name="section_id" class="form-select" required>
                        @foreach($sections as $section)
                            <option value="{{ $section->id }}"
                                {{ old('section_id', $student->section_id) == $section->id ? 'selected' : '' }}>
                                {{ $section->name }}
                            </option>
                        @endforeach
                    </select>

                    <div class="invalid-feedback"></div>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Academic Year</label>

                    <select name="academic_year_id" class="form-select">
                        <option value="">Select Academic Year</option>

                        @foreach($academicYears as $year)
                            <option value="{{ $year->id }}"
                                {{ old('academic_year_id', $student->academic_year_id) == $year->id ? 'selected' : '' }}>
                                {{ $year->name }}
                            </option>
                        @endforeach
                    </select>

                    <div class="invalid-feedback"></div>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Student Status</label>

                    <select name="status" class="form-select" required>
                        @foreach([
                            'active' => 'Active',
                            'inactive' => 'Inactive',
                            'transferred' => 'Transferred',
                            'graduated' => 'Graduated'
                        ] as $value => $label)
                            <option value="{{ $value }}"
                                {{ old('status', $student->status) == $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>

                    <div class="invalid-feedback"></div>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Previous School</label>

                    <input
                        type="text"
                        name="previous_school"
                        class="form-control"
                        value="{{ old('previous_school', $student->previous_school) }}"
                        placeholder="Enter previous school"
                    >

                    <div class="invalid-feedback"></div>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Medical Conditions</label>

                    <input
                        type="text"
                        name="medical_conditions"
                        class="form-control"
                        value="{{ old('medical_conditions', $student->medical_conditions) }}"
                        placeholder="None"
                    >

                    <div class="invalid-feedback"></div>
                </div>

            </div>

            {{-- Form Actions --}}
            <div class="d-flex flex-wrap gap-2 mt-5 pt-3 border-top">

                <button type="submit" id="updateStudentBtn" class="btn btn-primary px-4">
                    <i class="fas fa-save me-2"></i>
                    <span id="buttonText">Update Student</span>
                </button>

                <a href="{{ route('dashboard.students.show', $student) }}"
                   class="btn btn-outline-secondary px-4">
                    <i class="fas fa-times me-1"></i> Cancel
                </a>

            </div>

        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('editStudentForm');
    const submitButton = document.getElementById('updateStudentBtn');
    const buttonText = document.getElementById('buttonText');
    const photoInput = document.getElementById('photoInput');
    const photoPreview = document.getElementById('photoPreview');
    const errorBox = document.getElementById('formErrors');
    const errorList = document.getElementById('errorList');

    let isSubmitting = false;

    // Alertify configuration: TOP CENTRE
    if (typeof alertify !== 'undefined') {
        alertify.set('notifier', 'position', 'top-center');
        alertify.set('notifier', 'delay', 4);
    }

    // Display Alertify notifications
    function notify(message, type = 'error') {

        if (typeof alertify === 'undefined') {
            console.error('Alertify.js is not loaded:', message);
            return;
        }

        if (type === 'success') {
            alertify.success(message);
        } else {
            alertify.error(message);
        }
    }

    // Photo preview and validation
    photoInput.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) return;

        const allowedTypes = ['image/jpeg', 'image/png'];

        if (!allowedTypes.includes(file.type)) {
            this.value = '';
            notify('Please select a JPG, JPEG or PNG image.');
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            this.value = '';
            notify('The photo must not exceed 2MB.');
            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {
            photoPreview.src = event.target.result;
        };

        reader.readAsDataURL(file);
    });

    // Clear validation errors
    function clearErrors() {

        errorBox.classList.add('d-none');
        errorList.innerHTML = '';

        form.querySelectorAll('.is-invalid').forEach(field => {
            field.classList.remove('is-invalid');
        });

        form.querySelectorAll('.invalid-feedback').forEach(element => {
            element.textContent = '';
        });
    }

    // Display validation errors returned by Laravel
    function showErrors(errors) {

        clearErrors();

        let firstInvalidField = null;

        Object.entries(errors).forEach(([fieldName, messages]) => {

            const field = form.querySelector(`[name="${fieldName}"]`);

            if (field) {

                field.classList.add('is-invalid');

                const feedback = field.parentElement.querySelector('.invalid-feedback');

                if (feedback) {
                    feedback.textContent = messages[0];
                }

                if (!firstInvalidField) {
                    firstInvalidField = field;
                }
            }

            messages.forEach(message => {

                const item = document.createElement('li');
                item.textContent = message;

                errorList.appendChild(item);
            });
        });

        errorBox.classList.remove('d-none');

        if (firstInvalidField) {
            firstInvalidField.focus();
        }
    }

    // AJAX form submission
    form.addEventListener('submit', async function (event) {

        event.preventDefault();

        if (isSubmitting) return;

        clearErrors();

        isSubmitting = true;
        submitButton.disabled = true;

        buttonText.innerHTML =
            '<i class="fas fa-spinner fa-spin me-2"></i>Updating...';

        try {

            const formData = new FormData(form);

            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            });

            const responseText = await response.text();

            let data;

            try {
                data = JSON.parse(responseText);
            } catch (error) {

                console.error('Unexpected server response:', responseText);

                throw new Error(
                    'The server returned an unexpected response. Check Laravel logs.'
                );
            }

            // Laravel validation errors
            if (response.status === 422) {

                showErrors(data.errors || {});

                notify('Please correct the highlighted fields.');

                return;
            }

            // Other server errors
            if (!response.ok || !data.success) {

                throw new Error(
                    data.message || 'Unable to update student.'
                );
            }

            // Success notification
            notify(
                data.message || 'Student updated successfully!',
                'success'
            );

            // Redirect after notification
            setTimeout(function () {

                window.location.href =
                    data.redirect || "{{ route('dashboard.students.index') }}";

            }, 800);

        } catch (error) {

            console.error('Student update error:', error);

            notify(
                error.message || 'Something went wrong while updating the student.'
            );

        } finally {

            isSubmitting = false;
            submitButton.disabled = false;
            buttonText.textContent = 'Update Student';
        }
    });

});
</script>
@endpush
