
@extends('layouts.dashboard')

@section('title', 'Mark Attendance')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.attendance.index') }}">Attendance</a>
    </li>
    <li class="breadcrumb-item active">Mark Attendance</li>
@endsection

@section('content')

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Mark Attendance</h4>
            <p class="text-muted small mb-0">
                Record and manage daily student attendance.
            </p>
        </div>

        <a href="{{ route('dashboard.attendance.index') }}"
            class="btn btn-outline-secondary px-3">
            <i class="fas fa-arrow-left me-2"></i>Back to Attendance
        </a>
    </div>

    {{-- Class and Date Selection --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-bottom py-3 px-4">
            <div class="d-flex align-items-center gap-2">
                <div class="rounded-2 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center"
                    style="width:38px;height:38px;">
                    <i class="fas fa-sliders-h"></i>
                </div>
                <div>
                    <h6 class="fw-bold text-dark mb-0">Attendance Details</h6>
                    <small class="text-muted">Select the class, section and date.</small>
                </div>
            </div>
        </div>

        <div class="card-body p-3 p-md-4">
            <form method="POST" action="{{ route('dashboard.attendance.store') }}" id="attendanceForm">
                @csrf

                <div class="row g-3 align-items-end">

                    <div class="col-lg-3 col-md-6">
                        <label class="form-label small fw-semibold text-secondary">
                            Attendance Date <span class="text-danger">*</span>
                        </label>
                        <input type="date"
                            name="date"
                            id="attendanceDate"
                            class="form-control"
                            value="{{ $date }}"
                            onchange="checkLoadStudents()"
                            required>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label class="form-label small fw-semibold text-secondary">
                            Class <span class="text-danger">*</span>
                        </label>
                        <select name="class_id"
                            id="classSelect"
                            class="form-select"
                            onchange="loadSectionsAjax()"
                            required>
                            <option value="">Select Class</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}"
                                    {{ $classId == $class->id ? 'selected' : '' }}>
                                    {{ $class->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label class="form-label small fw-semibold text-secondary">
                            Section <span class="text-danger">*</span>
                        </label>
                        <select name="section_id"
                            id="sectionSelect"
                            class="form-select"
                            onchange="checkLoadStudents()"
                            required>
                            <option value="">Select Section</option>
                            @foreach($sections as $section)
                                <option value="{{ $section->id }}"
                                    {{ request('section_id') == $section->id ? 'selected' : '' }}>
                                    {{ $section->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <button type="button"
                            class="btn btn-primary w-100"
                            onclick="checkLoadStudents()">
                            <i class="fas fa-search me-2"></i>Load Students
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Students Container --}}
    <div id="studentsContainer" class="mt-4">

        @if($students->count() > 0)

            {{-- Student List Header --}}
            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white border-bottom px-3 px-md-4 py-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-2 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center"
                                style="width:42px;height:42px;">
                                <i class="fas fa-users fs-5"></i>
                            </div>

                            <div>
                                <h6 class="fw-bold text-dark mb-1">Student Attendance</h6>
                                <small class="text-muted">
                                    {{ $students->count() }} students in this class
                                </small>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <button type="button"
                                class="btn btn-outline-success btn-sm px-3"
                                onclick="markAll('present')">
                                <i class="fas fa-check-circle me-1"></i>All Present
                            </button>

                            <button type="button"
                                class="btn btn-outline-danger btn-sm px-3"
                                onclick="markAll('absent')">
                                <i class="fas fa-times-circle me-1"></i>All Absent
                            </button>
                        </div>

                    </div>
                </div>

                {{-- Attendance Table --}}
                <div class="card-body p-0">

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">

                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3 text-secondary small fw-semibold">#</th>
                                    <th class="py-3 text-secondary small fw-semibold">STUDENT</th>
                                    <th class="py-3 text-secondary small fw-semibold">ROLL NUMBER</th>
                                    <th class="py-3 text-center text-success small fw-semibold">PRESENT</th>
                                    <th class="py-3 text-center text-danger small fw-semibold">ABSENT</th>
                                    <th class="py-3 text-center text-warning small fw-semibold">LATE</th>
                                    <th class="py-3 text-center text-primary small fw-semibold">HALF DAY</th>
                                    <th class="py-3 text-secondary small fw-semibold">REMARKS</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($students as $i => $student)

                                    <tr>
                                        <td class="ps-4 text-muted small">
                                            {{ $i + 1 }}
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="{{ $student->user->photo_url }}"
                                                    class="rounded-circle border"
                                                    style="width:40px;height:40px;object-fit:cover;">

                                                <span class="fw-semibold text-dark small">
                                                    {{ $student->user->name }}
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="text-muted small">
                                                {{ $student->roll_number }}
                                            </span>
                                        </td>

                                        <td class="text-center">
                                            <input type="radio"
                                                name="attendance[{{ $student->id }}]"
                                                value="present"
                                                class="form-check-input"
                                                {{ $student->attendance_status === 'present' ? 'checked' : '' }}>
                                        </td>

                                        <td class="text-center">
                                            <input type="radio"
                                                name="attendance[{{ $student->id }}]"
                                                value="absent"
                                                class="form-check-input"
                                                {{ $student->attendance_status === 'absent' ? 'checked' : '' }}>
                                        </td>

                                        <td class="text-center">
                                            <input type="radio"
                                                name="attendance[{{ $student->id }}]"
                                                value="late"
                                                class="form-check-input"
                                                {{ $student->attendance_status === 'late' ? 'checked' : '' }}>
                                        </td>

                                        <td class="text-center">
                                            <input type="radio"
                                                name="attendance[{{ $student->id }}]"
                                                value="half_day"
                                                class="form-check-input"
                                                {{ $student->attendance_status === 'half_day' ? 'checked' : '' }}>
                                        </td>

                                        <td>
                                            <input type="text"
                                                name="remarks[{{ $student->id }}]"
                                                class="form-control form-control-sm"
                                                style="min-width:130px;"
                                                placeholder="Add remark...">
                                        </td>
                                    </tr>

                                @endforeach

                            </tbody>
                        </table>
                    </div>

                </div>

                {{-- Form Actions --}}
                <div class="card-footer bg-white border-top px-3 px-md-4 py-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            Review attendance before saving.
                        </small>

                        <div class="d-flex gap-2">
                            <a href="{{ route('dashboard.attendance.index') }}"
                                class="btn btn-light border px-3">
                                Cancel
                            </a>

                            <button type="submit"
                                form="attendanceForm"
                                class="btn btn-primary px-4">
                                <i class="fas fa-save me-2"></i>Save Attendance
                            </button>
                        </div>

                    </div>
                </div>

            </div>

        @endif

    </div>

@endsection

@push('scripts')
    <script>
        function loadSectionsAjax() {
            const classId = $('#classSelect').val();
            loadSections(classId, 'sectionSelect');
            $('#studentsContainer').html('');
        }

        function checkLoadStudents() {
            const classId   = $('#classSelect').val();
            const sectionId = $('#sectionSelect').val();
            const date      = $('#attendanceDate').val();

            if (classId && sectionId && date) {
                // Update hidden inputs
                $('input[name="class_id"]').val(classId);
                $('input[name="section_id"]').val(sectionId);
                $('input[name="date"]').val(date);

                loadStudentsForAttendance(classId, sectionId, date);
            }
        }

        // Add hidden inputs for form submission
        $('#attendanceForm').prepend(`
            <input type="hidden" name="class_id" value="${$('#classSelect').val()}">
            <input type="hidden" name="section_id" value="${$('#sectionSelect').val()}">
        `);

        // Auto load if class already selected
        $(document).ready(function() {
            const classId   = $('#classSelect').val();
            const sectionId = $('#sectionSelect').val();
            const date      = $('#attendanceDate').val();

            if (classId && sectionId) {
                loadStudentsForAttendance(classId, sectionId, date);
            }
        });
    </script>
@endpush
