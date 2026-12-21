
@extends('layouts.dashboard')

@section('title', 'Add Student')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.students.index') }}">Students</a>
    </li>
    <li class="breadcrumb-item active">Add Student</li>
@endsection

@section('content')

<div class="container-fluid">

    <div class="page-card">

        {{-- PAGE HEADER --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div>
                <h5 class="fw-bold mb-1" style="color:#1e293b;">
                    <i class="fas fa-user-plus me-2 text-primary"></i>
                    Register New Student
                </h5>

                <p class="text-muted small mb-0">
                    Enter the student's personal and academic information.
                </p>
            </div>

            <a href="{{ route('dashboard.students.index') }}"
               class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i>
                Back to Students
            </a>

        </div>

        {{-- VALIDATION ERRORS --}}
        <div id="formErrors" class="alert alert-danger d-none" role="alert">
            <strong>Please correct the following errors:</strong>
            <ul id="errorList" class="mb-0 mt-2"></ul>
        </div>

        <form
            id="createStudentForm"
            method="POST"
            action="{{ route('dashboard.students.store') }}"
            enctype="multipart/form-data"
        >

            @csrf

            {{-- ==========================================
                PERSONAL INFORMATION
            =========================================== --}}

            <div class="mb-4">
                <h6 class="fw-bold text-primary text-uppercase small">
                    <i class="fas fa-user me-2"></i>
                    Personal Information
                </h6>
                <hr>
            </div>

            <div class="row g-3">

                {{-- FULL NAME --}}
                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        Full Name <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        placeholder="Enter full name"
                        required
                    >

                    <div class="invalid-feedback"></div>
                </div>

                {{-- PHONE --}}
                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        Phone Number
                    </label>

                    <input
                        type="text"
                        name="phone"
                        class="form-control"
                        value="{{ old('phone') }}"
                        placeholder="e.g. 0712345678"
                    >

                    <div class="invalid-feedback"></div>
                </div>

                {{-- DATE OF BIRTH --}}
                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        Date of Birth <span class="text-danger">*</span>
                    </label>

                    <input
                        type="date"
                        name="date_of_birth"
                        class="form-control"
                        value="{{ old('date_of_birth') }}"
                        required
                    >

                    <div class="invalid-feedback"></div>
                </div>

                {{-- GENDER --}}
                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        Gender <span class="text-danger">*</span>
                    </label>

                    <select name="gender" class="form-select" required>
                        <option value="">Select Gender</option>

                        <option value="male"
                            {{ old('gender') == 'male' ? 'selected' : '' }}>
                            Male
                        </option>

                        <option value="female"
                            {{ old('gender') == 'female' ? 'selected' : '' }}>
                            Female
                        </option>

                        <option value="other"
                            {{ old('gender') == 'other' ? 'selected' : '' }}>
                            Other
                        </option>
                    </select>

                    <div class="invalid-feedback"></div>
                </div>

                {{-- BLOOD GROUP --}}
                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        Blood Group
                    </label>

                    <select name="blood_group" class="form-select">
                        <option value="">Select Blood Group</option>

                        @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg)
                            <option value="{{ $bg }}"
                                {{ old('blood_group') == $bg ? 'selected' : '' }}>
                                {{ $bg }}
                            </option>
                        @endforeach
                    </select>

                    <div class="invalid-feedback"></div>
                </div>

                {{-- ADDRESS --}}
                <div class="col-md-8">
                    <label class="form-label fw-semibold">
                        Address
                    </label>

                    <input
                        type="text"
                        name="address"
                        class="form-control"
                        value="{{ old('address') }}"
                        placeholder="Enter residential address"
                    >

                    <div class="invalid-feedback"></div>
                </div>

                {{-- STUDENT PHOTO --}}
                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        Student Photo
                    </label>

                    <input
                        type="file"
                        name="photo"
                        id="photoInput"
                        class="form-control"
                        accept="image/*"
                    >

                    <small class="text-muted">
                        Select a photo for the student's profile.
                    </small>

                    <div class="mt-2">
                        <img
                            id="photoPreview"
                            src="#"
                            alt="Student Photo Preview"
                            class="rounded border"
                            style="
                                width:90px;
                                height:90px;
                                object-fit:cover;
                                display:none;
                            "
                        >
                    </div>

                    <div class="invalid-feedback"></div>
                </div>

            </div>


            {{-- ==========================================
                ACADEMIC INFORMATION
            =========================================== --}}

            <div class="mt-5 mb-4">
                <h6 class="fw-bold text-primary text-uppercase small">
                    <i class="fas fa-graduation-cap me-2"></i>
                    Academic Information
                </h6>
                <hr>
            </div>

            <div class="row g-3">

                {{-- CLASS --}}
                <div class="col-md-4">

                    <label class="form-label fw-semibold">
                        Class <span class="text-danger">*</span>
                    </label>

                    <select
                        name="class_id"
                        class="form-select"
                        id="classSelect"
                        required
                    >

                        <option value="">Select Class</option>

                        @foreach($classes as $class)
                            <option
                                value="{{ $class->id }}"
                                {{ old('class_id') == $class->id ? 'selected' : '' }}
                            >
                                {{ $class->name }}
                            </option>
                        @endforeach

                    </select>

                    <div class="invalid-feedback"></div>

                </div>


                {{-- SECTION --}}
                <div class="col-md-4">

                    <label class="form-label fw-semibold">
                        Section <span class="text-danger">*</span>
                    </label>

                    <select
                        name="section_id"
                        class="form-select"
                        id="sectionSelect"
                        required
                        disabled
                    >

                        <option value="">
                            Select a class first
                        </option>

                    </select>

                    <div class="invalid-feedback"></div>

                    <small id="sectionHelp" class="text-muted">
                        Select a class to load its sections.
                    </small>

                </div>


                {{-- ACADEMIC YEAR --}}
                <div class="col-md-4">

                    <label class="form-label fw-semibold">
                        Academic Year <span class="text-danger">*</span>
                    </label>

                    <select
                        name="academic_year_id"
                        class="form-select"
                        required
                    >

                        <option value="">Select Academic Year</option>

                        @foreach($academicYears as $year)
                            <option
                                value="{{ $year->id }}"
                                {{ old('academic_year_id', $year->is_current ? $year->id : '') == $year->id ? 'selected' : '' }}
                            >
                                {{ $year->name }}
                            </option>
                        @endforeach

                    </select>

                    <div class="invalid-feedback"></div>

                </div>


                {{-- ADMISSION DATE --}}
                <div class="col-md-4">

                    <label class="form-label fw-semibold">
                        Admission Date <span class="text-danger">*</span>
                    </label>

                    <input
                        type="date"
                        name="admission_date"
                        class="form-control"
                        value="{{ old('admission_date', date('Y-m-d')) }}"
                        required
                    >

                    <div class="invalid-feedback"></div>

                </div>


                {{-- PREVIOUS SCHOOL --}}
                <div class="col-md-4">

                    <label class="form-label fw-semibold">
                        Previous School
                    </label>

                    <input
                        type="text"
                        name="previous_school"
                        class="form-control"
                        value="{{ old('previous_school') }}"
                        placeholder="Enter previous school"
                    >

                    <div class="invalid-feedback"></div>

                </div>


                {{-- MEDICAL CONDITIONS --}}
                <div class="col-md-4">

                    <label class="form-label fw-semibold">
                        Medical Conditions
                    </label>

                    <input
                        type="text"
                        name="medical_conditions"
                        class="form-control"
                        value="{{ old('medical_conditions') }}"
                        placeholder="None"
                    >

                    <div class="invalid-feedback"></div>

                </div>

            </div>


            {{-- ==========================================
                FORM ACTIONS
            =========================================== --}}

            <div class="d-flex flex-wrap gap-2 mt-5 pt-4 border-top">

                <button
                    type="submit"
                    id="submitStudentBtn"
                    class="btn btn-primary px-4"
                >

                    <i class="fas fa-save me-2"></i>

                    <span id="buttonText">
                        Register Student
                    </span>

                </button>

                <a
                    href="{{ route('dashboard.students.index') }}"
                    class="btn btn-outline-secondary px-4"
                >
                    <i class="fas fa-times me-1"></i>
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

@endsection


{{-- ==========================================
    JAVASCRIPT
=========================================== --}}

@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    // ==========================================
    // ELEMENT REFERENCES
    // ==========================================

    const form = document.getElementById('createStudentForm');

    const classSelect = document.getElementById('classSelect');

    const sectionSelect = document.getElementById('sectionSelect');

    const sectionHelp = document.getElementById('sectionHelp');

    const submitButton = document.getElementById('submitStudentBtn');

    const buttonText = document.getElementById('buttonText');

    const photoInput = document.getElementById('photoInput');

    const photoPreview = document.getElementById('photoPreview');

    const errorBox = document.getElementById('formErrors');

    const errorList = document.getElementById('errorList');

    let isSubmitting = false;

    let sectionRequestController = null;


    // ==========================================
    // ALERTIFY CONFIGURATION
    // ==========================================

    if (typeof alertify !== 'undefined') {

        alertify.set('notifier', 'position', 'top-center');

        alertify.set('notifier', 'delay', 4);

    }


    function notify(message, type = 'error') {

        if (typeof alertify === 'undefined') {

            console.error(message);

            return;
        }

        if (type === 'success') {

            alertify.success(message);

        } else {

            alertify.error(message);

        }

    }


    // ==========================================
    // SECTION AJAX URL
    // Uses existing route in web.php
    // dashboard.ajax.sections
    // ==========================================

    const sectionsUrl = @json(
        route('dashboard.ajax.sections', ['classId' => '__CLASS_ID__'])
    );


    // ==========================================
    // LOAD SECTIONS FROM DATABASE
    // ==========================================

    async function loadSections(classId, selectedSectionId = '') {

        // Cancel an older request if the user changes class quickly.
        if (sectionRequestController) {

            sectionRequestController.abort();

        }

        sectionSelect.innerHTML = '';

        if (!classId) {

            sectionSelect.innerHTML =
                '<option value="">Select a class first</option>';

            sectionSelect.disabled = true;

            sectionHelp.textContent =
                'Select a class to load its sections.';

            return;
        }

        sectionSelect.disabled = true;

        sectionSelect.innerHTML =
            '<option value="">Loading sections...</option>';

        sectionHelp.textContent = 'Fetching sections from the database...';

        sectionRequestController = new AbortController();

        try {

            const url = sectionsUrl.replace(
                '__CLASS_ID__',
                encodeURIComponent(classId)
            );

            const response = await fetch(url, {

                method: 'GET',

                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },

                signal: sectionRequestController.signal

            });

            const data = await response.json();

            if (!response.ok) {

                throw new Error(
                    data.message || 'Unable to retrieve sections.'
                );

            }

            // Accept either a raw array or an object containing sections.
            const sections = Array.isArray(data)
                ? data
                : (data.sections || data.data || []);

            console.log('Selected class ID:', classId);

            console.log('Sections returned:', sections);

            sectionSelect.innerHTML =
                '<option value="">Select Section</option>';

            if (!sections.length) {

                sectionSelect.innerHTML =
                    '<option value="">No sections available for this class</option>';

                sectionHelp.textContent =
                    'No sections were found for the selected class.';

                return;
            }

            // Insert sections into dropdown.
            sections.forEach(function (section) {

                const option = document.createElement('option');

                option.value = section.id;

                option.textContent = section.name;

                if (
                    String(section.id) === String(selectedSectionId)
                ) {

                    option.selected = true;

                }

                sectionSelect.appendChild(option);

            });

            sectionSelect.disabled = false;

            sectionHelp.textContent =
                sections.length + ' section(s) available.';

        } catch (error) {

            if (error.name === 'AbortError') {

                return;

            }

            console.error('Section loading error:', error);

            sectionSelect.innerHTML =
                '<option value="">Unable to load sections</option>';

            sectionHelp.textContent =
                'There was a problem loading sections.';

            notify(error.message);

        } finally {

            if (
                sectionRequestController &&
                !sectionRequestController.signal.aborted
            ) {

                sectionSelect.disabled = false;

            }

        }

    }


    // ==========================================
    // CLASS CHANGE EVENT
    // ==========================================

    classSelect.addEventListener('change', function () {

        loadSections(this.value);

    });


    // ==========================================
    // RESTORE OLD SECTION AFTER VALIDATION ERROR
    // ==========================================

    const oldClassId = @json(old('class_id'));

    const oldSectionId = @json(old('section_id'));

    if (oldClassId) {

        classSelect.value = oldClassId;

        loadSections(oldClassId, oldSectionId);

    }


    // ==========================================
    // STUDENT PHOTO PREVIEW
    // ==========================================

    photoInput.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) {

            photoPreview.style.display = 'none';

            photoPreview.src = '#';

            return;
        }

        if (!file.type.startsWith('image/')) {

            this.value = '';

            photoPreview.style.display = 'none';

            notify('Please select a valid image file.');

            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {

            photoPreview.src = event.target.result;

            photoPreview.style.display = 'block';

        };

        reader.readAsDataURL(file);

    });


    // ==========================================
    // CLEAR VALIDATION ERRORS
    // ==========================================

    function clearErrors() {

        errorBox.classList.add('d-none');

        errorList.innerHTML = '';

        form.querySelectorAll('.is-invalid').forEach(function (field) {

            field.classList.remove('is-invalid');

        });

        form.querySelectorAll('.invalid-feedback').forEach(function (element) {

            element.textContent = '';

        });

    }


    // ==========================================
    // DISPLAY VALIDATION ERRORS
    // ==========================================

    function showErrors(errors) {

        clearErrors();

        let firstInvalidField = null;

        Object.entries(errors).forEach(function ([fieldName, messages]) {

            const field = form.querySelector(
                `[name="${fieldName}"]`
            );

            if (field) {

                field.classList.add('is-invalid');

                const feedback = field.parentElement.querySelector(
                    '.invalid-feedback'
                );

                if (feedback) {

                    feedback.textContent = messages[0];

                }

                if (!firstInvalidField) {

                    firstInvalidField = field;

                }

            }

            messages.forEach(function (message) {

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


    // ==========================================
    // AJAX FORM SUBMISSION
    // ==========================================

    form.addEventListener('submit', async function (event) {

        event.preventDefault();

        if (isSubmitting) return;

        clearErrors();

        // Do not submit while sections are still loading.
        if (sectionSelect.disabled) {

            notify('Please wait for the sections to finish loading.');

            return;

        }

        if (!sectionSelect.value) {

            sectionSelect.classList.add('is-invalid');

            const feedback = sectionSelect.parentElement.querySelector(
                '.invalid-feedback'
            );

            if (feedback) {

                feedback.textContent =
                    'Please select a section for this student.';

            }

            notify('Please select a section.');

            sectionSelect.focus();

            return;

        }

        isSubmitting = true;

        submitButton.disabled = true;

        buttonText.innerHTML =
            '<i class="fas fa-spinner fa-spin me-2"></i>Registering...';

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

                console.error(
                    'Unexpected server response:',
                    responseText
                );

                throw new Error(
                    'The server returned an unexpected response. Check Laravel logs.'
                );

            }

            // VALIDATION ERRORS
            if (response.status === 422) {

                showErrors(data.errors || {});

                notify('Please correct the highlighted fields.');

                return;

            }

            // OTHER SERVER ERRORS
            if (!response.ok || !data.success) {

                throw new Error(
                    data.message || 'Unable to register student.'
                );

            }

            // SUCCESS
            notify(
                data.message || 'Student registered successfully!',
                'success'
            );

            setTimeout(function () {

                window.location.href =
                    data.redirect ||
                    "{{ route('dashboard.students.index') }}";

            }, 800);

        } catch (error) {

            console.error('Student registration error:', error);

            notify(
                error.message ||
                'Something went wrong while registering the student.'
            );

        } finally {

            isSubmitting = false;

            submitButton.disabled = false;

            buttonText.textContent = 'Register Student';

        }

    });

});

</script>

@endpush
