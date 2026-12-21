
@extends('layouts.dashboard')

@section('title', 'Class Report Cards')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.exams.index') }}">Examinations</a>
    </li>
    <li class="breadcrumb-item active">Class Report Cards</li>
@endsection

@section('content')
<div class="container-fluid">

    {{-- Page Header --}}
    <div class="page-card mb-4 no-print">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h4 class="mb-1">
                    <i class="fas fa-file-invoice me-2"></i>
                    Class Report Cards
                </h4>
                <p class="text-muted mb-0">
                    Select an examination and class to generate report cards for all students.
                </p>
            </div>

            <a href="{{ route('dashboard.exams.index') }}"
               class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>
                Back to Exams
            </a>
        </div>
    </div>

    {{-- Selection Form --}}
    <div class="page-card mb-4 no-print">
        <h5 class="mb-3">
            <i class="fas fa-filter me-2"></i>
            Report Card Selection
        </h5>

        <form method="GET"
              action="{{ route('dashboard.exams.class-reports') }}"
              id="reportCardFilterForm">

            <div class="row g-3">

                {{-- Examination --}}
                <div class="col-md-5">
                    <label for="exam_id" class="form-label">
                        Examination <span class="text-danger">*</span>
                    </label>

                    <select name="exam_id"
                            id="exam_id"
                            class="form-select"
                            required>
                        <option value="">Select Examination</option>

                        @foreach($exams as $examOption)
                            <option value="{{ $examOption->id }}"
                                {{ (string) request('exam_id') === (string) $examOption->id ? 'selected' : '' }}>
                                {{ $examOption->name }}
                                ({{ $examOption->academicYear->name ?? 'No Academic Year' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Class --}}
                <div class="col-md-5">
                    <label for="class_id" class="form-label">
                        Class <span class="text-danger">*</span>
                    </label>

                    <select name="class_id"
                            id="class_id"
                            class="form-select"
                            required>
                        <option value="">Select Class</option>

                        @foreach($classes as $classOption)
                            <option value="{{ $classOption->id }}"
                                {{ (string) request('class_id') === (string) $classOption->id ? 'selected' : '' }}>
                                {{ $classOption->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Submit --}}
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search me-1"></i>
                        Fetch
                    </button>
                </div>

            </div>
        </form>
    </div>

    {{-- Report Cards --}}
    @if($exam)

        <div class="page-card">

            {{-- Report Heading --}}
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4 no-print">
                <div>
                    <h5 class="mb-1">Generated Report Cards</h5>
                    <p class="text-muted mb-0">
                        {{ $students->count() }} student(s) found
                    </p>
                </div>

                @if($students->isNotEmpty())
                    <button type="button"
                            onclick="window.print()"
                            class="btn btn-success">
                        <i class="fas fa-print me-1"></i>
                        Print All Report Cards
                    </button>
                @endif
            </div>

            @forelse($students as $student)

                <div class="report-card-print">

                    {{-- School Header --}}
                    <div class="text-center mb-4">
                        <h3 class="fw-bold mb-1">
                            {{ config('app.name', 'Tumaini School') }}
                        </h3>

                        <h5 class="mb-1">STUDENT ACADEMIC REPORT</h5>

                        <p class="mb-0">
                            {{ $exam->name }}
                        </p>
                    </div>

                    <hr>

                    {{-- Student Information --}}
                    <div class="row mb-4">

                        <div class="col-8">
                            <p>
                                <strong>Student Name:</strong>
                                {{ $student->user->name ?? 'N/A' }}
                            </p>

                            <p>
                                <strong>Admission Number:</strong>
                                {{ $student->admission_number ?? 'N/A' }}
                            </p>

                            <p>
                                <strong>Class:</strong>
                                {{ $student->class->name ?? 'N/A' }}
                            </p>

                            <p>
                                <strong>Section:</strong>
                                {{ $student->section->name ?? 'N/A' }}
                            </p>
                        </div>

                        <div class="col-4 text-end">
                            <p>
                                <strong>Academic Year:</strong>
                                {{ $exam->academicYear->name ?? 'N/A' }}
                            </p>

                            <p>
                                <strong>Roll Number:</strong>
                                {{ $student->roll_number ?? 'N/A' }}
                            </p>
                        </div>

                    </div>

                    {{-- Academic Performance --}}
                    <h6 class="fw-bold mb-2">
                        ACADEMIC PERFORMANCE
                    </h6>

                    <table class="table table-bordered table-sm">
                        <thead>
                            <tr>
                                <th width="5%">#</th>
                                <th>Subject</th>
                                <th width="15%">Full Marks</th>
                                <th width="15%">Marks Obtained</th>
                                <th width="12%">Grade</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($student->marks as $index => $mark)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $mark->subject->name ?? 'N/A' }}</td>
                                    <td>{{ $mark->full_marks }}</td>
                                    <td>{{ $mark->marks_obtained }}</td>
                                    <td>{{ $mark->grade ?? '-' }}</td>
                                    <td>{{ $mark->remarks ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">
                                        No marks have been entered for this examination.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    {{-- Performance Summary --}}
                    <div class="row mt-4">
                        <div class="col-3">
                            <strong>Total Marks:</strong>
                            {{ $student->total_obtained ?? 0 }}
                        </div>

                        <div class="col-3">
                            <strong>Out of:</strong>
                            {{ $student->total_full ?? 0 }}
                        </div>

                        <div class="col-3">
                            <strong>Percentage:</strong>
                            {{ $student->percentage ?? 0 }}%
                        </div>

                        <div class="col-3">
                            <strong>Overall Grade:</strong>
                            {{ $student->overall_grade ?? '-' }}
                        </div>
                    </div>

                    {{-- Teacher Comments --}}
                    <div class="mt-5">
                        <div class="row">
                            <div class="col-6">
                                <p>Class Teacher's Remarks:</p>
                                <div class="border-bottom mb-4"></div>
                                <p>Signature: ____________________</p>
                            </div>

                            <div class="col-6">
                                <p>Head Teacher's Remarks:</p>
                                <div class="border-bottom mb-4"></div>
                                <p>Signature: ____________________</p>
                            </div>
                        </div>
                    </div>

                    {{-- Generated Date --}}
                    <div class="text-center mt-4">
                        <small class="text-muted">
                            Generated on {{ now()->format('d M Y') }}
                        </small>
                    </div>

                </div>

            @empty

                <div class="text-center py-5 no-print">
                    <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                    <h5>No Students Found</h5>
                    <p class="text-muted mb-0">
                        No students were found for the selected class.
                    </p>
                </div>

            @endforelse

        </div>

    @else

        {{-- Initial State --}}
        <div class="page-card text-center py-5 no-print">
            <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
            <h5>Select an Examination and Class</h5>
            <p class="text-muted mb-0">
                Choose the examination and class above to generate student report cards.
            </p>
        </div>

    @endif

</div>
@endsection

{{-- Styles --}}
@push('styles')
<style>
    .report-card-print {
        background: #fff;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 30px;
        margin-bottom: 30px;
        color: #212529;
    }

    @media print {

        @page {
            size: A4 portrait;
            margin: 12mm;
        }

        body {
            background: #fff !important;
        }

        .sidebar,
        .topbar,
        .page-header,
        .breadcrumb,
        .no-print,
        .btn,
        footer {
            display: none !important;
        }

        .main-content,
        .container-fluid,
        .page-card {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            box-shadow: none !important;
            background: #fff !important;
        }

        .report-card-print {
            width: 100%;
            min-height: 250mm;
            margin: 0;
            padding: 10mm;
            border: none;
            border-radius: 0;
            page-break-after: always;
            break-after: page;
        }

        .report-card-print:last-child {
            page-break-after: auto;
            break-after: auto;
        }

        .report-card-print .table {
            font-size: 11px;
            width: 100%;
        }

        .report-card-print .table th,
        .report-card-print .table td {
            padding: 6px;
        }

        .report-card-print,
        .report-card-print table {
            color: #000 !important;
        }
    }
</style>
@endpush
