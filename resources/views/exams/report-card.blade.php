
@extends('layouts.dashboard')

@section('title', 'CBC Learner Report Cards')

@section('breadcrumb')
    <li class="breadcrumb-item">Examinations</li>
    <li class="breadcrumb-item active">CBC Report Cards</li>
@endsection

@section('content')

{{-- =====================================================
    PAGE HEADER
===================================================== --}}

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4 no-print">
    <div>
        <h4 class="fw-bold text-dark mb-1">CBC Learner Report Cards</h4>
        <p class="text-muted mb-0">
            Manage class examination results and generate individual learner reports.
        </p>
    </div>

    <div class="report-page-icon">
        <i class="fas fa-file-invoice"></i>
    </div>
</div>


{{-- =====================================================
    FILTERS
===================================================== --}}

<div class="page-card filter-card mb-4 no-print">

    <div class="filter-heading">
        <div class="filter-icon">
            <i class="fas fa-sliders-h"></i>
        </div>

        <div>
            <h6 class="fw-bold mb-1">Report Configuration</h6>
            <small class="text-muted">Choose a class and examination.</small>
        </div>
    </div>

    <form method="GET"
          action="{{ route('dashboard.exams.class-reports') }}"
          class="p-3">

        <div class="row g-3 align-items-end">

            <div class="col-md-5">
                <label class="form-label fw-semibold">Class / Grade</label>

                <select name="class_id" class="form-select" required>
                    <option value="">Select Class</option>

                    @foreach($classes as $class)
                        <option value="{{ $class->id }}"
                            {{ request('class_id') == $class->id ? 'selected' : '' }}>
                            {{ $class->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-5">
                <label class="form-label fw-semibold">Examination / Assessment</label>

                <select name="exam_id" class="form-select" required>
                    <option value="">Select Examination</option>

                    @foreach($exams as $item)
                        <option value="{{ $item->id }}"
                            {{ request('exam_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->name }}
                            @if($item->academicYear)
                                - {{ $item->academicYear->name }}
                            @endif
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100 generate-btn">
                    <i class="fas fa-search me-2"></i>Generate
                </button>
            </div>

        </div>
    </form>
</div>


{{-- =====================================================
    RESULTS AND REPORT GENERATION
===================================================== --}}

@if($exam && $selectedClass)

    <div class="page-card results-card mb-4">

        {{-- RESULTS HEADER --}}
        <div class="results-heading no-print">

            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="status-dot"></span>
                    <span class="text-uppercase small fw-bold text-success">
                        Results Generated
                    </span>
                </div>

                <h5 class="fw-bold mb-1">
                    {{ $selectedClass->name }}
                    <span class="text-muted fw-normal">/</span>
                    {{ $exam->name }}
                </h5>

                <div class="text-muted small">
                    {{ $exam->academicYear->name ?? 'Academic Year not specified' }}
                </div>
            </div>

            <div class="results-statistics">
                <div class="stat-item">
                    <strong>{{ $students->count() }}</strong>
                    <span>Learners</span>
                </div>

                <div class="stat-item">
                    <strong>{{ $subjects->count() }}</strong>
                    <span>Subjects</span>
                </div>
            </div>

        </div>


        {{-- SELECTION TOOLBAR --}}
        <div class="selection-toolbar no-print">

            <div>
                <h6 class="fw-bold mb-1">
                    <i class="fas fa-users text-primary me-2"></i>
                    Select Learners
                </h6>

                <small class="text-muted">
                    Choose individual learners or select the entire class.
                </small>
            </div>

            <div class="selection-actions">

                <span class="selection-counter" id="selectedCount">
                    0 selected
                </span>

                <button type="button"
                        class="btn btn-light btn-sm"
                        id="selectAllBtn">
                    <i class="fas fa-check-double me-1"></i>
                    Select All
                </button>

                <button type="button"
                        class="btn btn-light btn-sm"
                        id="clearSelectionBtn">
                    <i class="fas fa-times me-1"></i>
                    Clear
                </button>

                <button type="button"
                        class="btn btn-success btn-sm px-3"
                        id="printSelectedBtn"
                        disabled>
                    <i class="fas fa-print me-2"></i>
                    Print Selected
                </button>

            </div>
        </div>


        {{-- CLASS RESULTS TABLE --}}
        <div class="table-responsive results-table-wrapper no-print">

            <table class="table table-hover align-middle mb-0"
                   id="classReportTable">

                <thead>
                    <tr>
                        <th class="text-center checkbox-column">
                            <input type="checkbox"
                                   id="selectAllCheckbox"
                                   class="form-check-input"
                                   title="Select all learners">
                        </th>

                        <th class="text-center">Rank</th>
                        <th>Admission No.</th>
                        <th>Student Name</th>

                        @foreach($subjects as $subject)
                            <th class="text-center subject-heading">
                                {{ $subject->name }}
                                <small>/ {{ $subject->full_marks }}</small>
                            </th>
                        @endforeach

                        <th class="text-center">Total</th>
                        <th class="text-center">Percentage</th>
                        <th class="text-center">Grade</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($students as $student)

                        <tr>

                            <td class="text-center">
                                <input type="checkbox"
                                       class="form-check-input student-checkbox"
                                       value="{{ $student->id }}"
                                       aria-label="Select {{ $student->user->name ?? 'learner' }}">
                            </td>

                            <td class="text-center">
                                @if($student->rank == 1)
                                    <span class="rank-badge rank-first">1</span>
                                @elseif($student->rank == 2)
                                    <span class="rank-badge rank-second">2</span>
                                @elseif($student->rank == 3)
                                    <span class="rank-badge rank-third">3</span>
                                @else
                                    <span class="fw-semibold">
                                        {{ $student->rank ?? '-' }}
                                    </span>
                                @endif
                            </td>

                            <td class="text-muted">
                                {{ $student->admission_number ?? '-' }}
                            </td>

                            <td>
                                <div class="student-name">
                                    {{ $student->user->name ?? 'Unknown Student' }}
                                </div>

                                @if($student->section)
                                    <small class="text-muted">
                                        {{ $student->section->name }}
                                    </small>
                                @endif
                            </td>

                            @foreach($subjects as $subject)

                                @php
                                    $subjectMark = $student->marks
                                        ->firstWhere('subject_id', $subject->id);
                                @endphp

                                <td class="text-center">
                                    @if($subjectMark)
                                        <span class="mark-value">
                                            {{ $subjectMark->marks_obtained }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                            @endforeach

                            <td class="text-center">
                                <strong>
                                    {{ $student->total_obtained ?? 0 }}
                                </strong>
                                <small class="text-muted">
                                    / {{ $student->total_full ?? 0 }}
                                </small>
                            </td>

                            <td class="text-center">
                                <span class="percentage-value">
                                    {{ number_format($student->percentage ?? 0, 2) }}%
                                </span>
                            </td>

                            <td class="text-center">
                                <span class="grade-badge">
                                    {{ $student->overall_grade ?? '-' }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="{{ $subjects->count() + 7 }}"
                                class="text-center py-5">

                                <i class="fas fa-user-graduate fa-2x text-muted mb-3"></i>

                                <h6 class="fw-bold">No learners found</h6>

                                <p class="text-muted mb-0">
                                    There are no learners registered in this class.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

        @if($students->count())
            <div class="results-footer no-print">
                <i class="fas fa-info-circle me-1"></i>
                Select learners using the checkboxes. Each selected report card
                will be printed on its own A4 page.
            </div>
        @endif

    </div>


    {{-- =====================================================
        INDIVIDUAL LEARNER REPORT CARDS
    ====================================================== --}}

    <div id="reportCardsContainer">

        @foreach($students as $student)

            @php
                $studentMarks = $student->marks->keyBy('subject_id');
            @endphp

            <div class="cbc-report-card"
                 id="report-card-{{ $student->id }}">

                {{-- REPORT HEADER --}}
                <div class="cbc-header">

                    <div class="school-identity">

                        <div class="school-logo">
                            <i class="fas fa-graduation-cap"></i>
                        </div>

                        <div>
                            <h2>{{ config('app.name', 'TUMAINI JUNIOR SCHOOL') }}</h2>
                            <div class="school-motto">LEARN • GROW • EXCEL</div>
                            <div class="school-description">
                                COMPETENCY BASED EDUCATION
                            </div>
                        </div>

                    </div>

                    <div class="report-title">
                        <span class="report-type">LEARNER REPORT</span>
                        <h3>LEARNER PROGRESS</h3>
                        <strong>{{ strtoupper($exam->name) }}</strong>
                        <small>{{ $exam->academicYear->name ?? '-' }}</small>
                    </div>

                </div>


                {{-- LEARNER DETAILS --}}
                <div class="report-section">

                    <div class="section-heading">
                        <span>01</span>
                        LEARNER PARTICULARS
                    </div>

                    <div class="learner-details">

                        <div class="learner-avatar">
                            <i class="fas fa-user-graduate"></i>
                        </div>

                        <div class="learner-detail-content">

                            <div class="learner-full-name">
                                <small>LEARNER'S FULL NAME</small>
                                <strong>
                                    {{ $student->user->name ?? 'Unknown Learner' }}
                                </strong>
                            </div>

                            <div class="learner-detail-grid">

                                <div>
                                    <small>ADMISSION NUMBER</small>
                                    <strong>{{ $student->admission_number ?? '-' }}</strong>
                                </div>

                                <div>
                                    <small>CLASS / GRADE</small>
                                    <strong>{{ $selectedClass->name }}</strong>
                                </div>

                                <div>
                                    <small>STREAM</small>
                                    <strong>{{ $student->section->name ?? '-' }}</strong>
                                </div>

                                <div>
                                    <small>ACADEMIC YEAR</small>
                                    <strong>{{ $exam->academicYear->name ?? '-' }}</strong>
                                </div>

                            </div>
                        </div>

                    </div>

                </div>


                {{-- LEARNING AREA RESULTS --}}
                <div class="report-section">

                    <div class="section-heading">
                        <span>02</span>
                        LEARNING AREA PERFORMANCE
                    </div>

                    <table class="report-table">

                        <thead>
                            <tr>
                                <th class="number-column">NO.</th>
                                <th>LEARNING AREA</th>
                                <th class="percentage-column">PERCENTAGE</th>
                                <th class="level-column">ACHIEVEMENT LEVEL</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($subjects as $index => $subject)

                                @php
                                    $subjectMark = $studentMarks->get($subject->id);

                                    $obtained = $subjectMark
                                        ? (float) $subjectMark->marks_obtained
                                        : null;

                                    $maximum = $subjectMark
                                        ? (float) ($subjectMark->full_marks ?? 0)
                                        : 0;

                                    if ($maximum <= 0) {
                                        $maximum = (float) ($subject->full_marks ?? 0);
                                    }

                                    $subjectPercentage = (
                                        $obtained !== null && $maximum > 0
                                    )
                                        ? ($obtained / $maximum) * 100
                                        : null;

                                    $achievementLevel = null;
                                    $achievementName = null;

                                    if ($subjectPercentage !== null) {

                                        if ($subjectPercentage >= 80) {
                                            $achievementLevel = 'EE';
                                            $achievementName = 'Exceeding Expectations';
                                        } elseif ($subjectPercentage >= 60) {
                                            $achievementLevel = 'ME';
                                            $achievementName = 'Meeting Expectations';
                                        } elseif ($subjectPercentage >= 40) {
                                            $achievementLevel = 'AE';
                                            $achievementName = 'Approaching Expectations';
                                        } else {
                                            $achievementLevel = 'BE';
                                            $achievementName = 'Below Expectations';
                                        }
                                    }
                                @endphp

                                <tr>

                                    <td class="text-center">
                                        {{ $index + 1 }}
                                    </td>

                                    <td class="learning-area">
                                        {{ $subject->name }}
                                    </td>

                                    <td class="text-center percentage-cell">
                                        @if($subjectPercentage !== null)
                                            {{ number_format($subjectPercentage, 0) }}%
                                        @else
                                            <span class="not-assessed">Not assessed</span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        @if($achievementLevel)
                                            <span class="achievement-badge {{ strtolower($achievementLevel) }}">
                                                <strong>{{ $achievementLevel }}</strong>
                                                <small>{{ $achievementName }}</small>
                                            </span>
                                        @else
                                            <span class="not-assessed">Not assessed</span>
                                        @endif
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4" class="text-center">
                                        No learning areas found.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- PERFORMANCE SUMMARY --}}
                <div class="performance-summary">

                    <div class="performance-item">
                        <small>TOTAL MARKS</small>
                        <strong>
                            {{ $student->total_obtained ?? 0 }}
                            <span>/ {{ $student->total_full ?? 0 }}</span>
                        </strong>
                    </div>

                    <div class="performance-item">
                        <small>OVERALL PERCENTAGE</small>
                        <strong>
                            {{ number_format($student->percentage ?? 0, 2) }}%
                        </strong>
                    </div>

                    <div class="performance-item">
                        <small>OVERALL GRADE</small>
                        <strong>{{ $student->overall_grade ?? '-' }}</strong>
                    </div>

                    <div class="performance-item">
                        <small>CLASS POSITION</small>
                        <strong>{{ $student->rank ?? '-' }}</strong>
                    </div>

                </div>


                {{-- ACHIEVEMENT LEVEL GUIDE --}}
                <div class="report-section compact-section">

                    <div class="section-heading">
                        <span>03</span>
                        ACHIEVEMENT LEVEL GUIDE
                    </div>

                    <div class="achievement-guide">

                        <div class="guide-item ee">
                            <strong>EE</strong>
                            <span>80–100%</span>
                            <small>Exceeding Expectations</small>
                        </div>

                        <div class="guide-item me">
                            <strong>ME</strong>
                            <span>60–79%</span>
                            <small>Meeting Expectations</small>
                        </div>

                        <div class="guide-item ae">
                            <strong>AE</strong>
                            <span>40–59%</span>
                            <small>Approaching Expectations</small>
                        </div>

                        <div class="guide-item be">
                            <strong>BE</strong>
                            <span>0–39%</span>
                            <small>Below Expectations</small>
                        </div>

                    </div>

                    <div class="cbc-note">
                        Achievement levels are calculated using the school's
                        configured examination percentage bands. These bands
                        are a school reporting guide and are not an official
                        KNEC percentage-to-achievement conversion.
                    </div>

                </div>


                {{-- SIGNATURES --}}
                <div class="signature-area">

                    <div class="signature-block">
                        <div class="signature-line"></div>
                        <strong>CLASS TEACHER</strong>
                        <small>Signature and Date</small>
                    </div>

                    <div class="stamp-block">
                        <div class="stamp-circle">
                            SCHOOL<br>STAMP
                        </div>
                    </div>

                    <div class="signature-block">
                        <div class="signature-line"></div>
                        <strong>HEAD TEACHER</strong>
                        <small>Signature and Date</small>
                    </div>

                </div>


                {{-- REPORT FOOTER --}}
                <div class="cbc-footer">
                    <span>{{ config('app.name', 'Tumaini Junior School') }}</span>
                    <span>{{ $exam->name }}</span>
                    <span>LEARNER PROGRESS REPORT</span>
                </div>

            </div>

        @endforeach

    </div>

@else

    <div class="page-card empty-state no-print">
        <div class="empty-state-icon">
            <i class="fas fa-file-invoice"></i>
        </div>

        <h5 class="fw-bold">Generate Learner Reports</h5>

        <p class="text-muted mb-0">
            Select a class and examination to view examination results
            and generate individual learner reports.
        </p>
    </div>

@endif

@endsection


{{-- =====================================================
    PAGE STYLES
===================================================== --}}

@push('styles')
<style>

/* GENERAL INTERFACE */

.report-page-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: #eaf2ff;
    color: #2459a6;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}

.filter-card,
.results-card {
    border: 1px solid #e8edf3;
    border-radius: 12px;
    overflow: hidden;
    background: #fff;
}

.filter-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 17px 20px;
    border-bottom: 1px solid #edf0f4;
}

.filter-icon {
    width: 38px;
    height: 38px;
    border-radius: 9px;
    background: #edf4ff;
    color: #2459a6;
    display: flex;
    align-items: center;
    justify-content: center;
}

.generate-btn {
    min-height: 40px;
    font-weight: 600;
}


/* RESULTS HEADING */

.results-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 20px;
    border-bottom: 1px solid #edf0f4;
}

.status-dot {
    height: 8px;
    width: 8px;
    border-radius: 50%;
    background: #16a34a;
}

.results-statistics {
    display: flex;
    gap: 12px;
}

.stat-item {
    min-width: 80px;
    padding: 10px 14px;
    background: #f8fafc;
    border: 1px solid #edf0f4;
    border-radius: 9px;
    display: flex;
    flex-direction: column;
    text-align: center;
}

.stat-item strong {
    color: #17365d;
    font-size: 18px;
}

.stat-item span {
    color: #64748b;
    font-size: 11px;
}


/* SELECTION TOOLBAR */

.selection-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    padding: 16px 20px;
    background: #fbfcfe;
    border-bottom: 1px solid #edf0f4;
}

.selection-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
}

.selection-counter {
    background: #eaf2ff;
    color: #2459a6;
    padding: 7px 12px;
    border-radius: 7px;
    font-size: 12px;
    font-weight: 700;
}


/* RESULTS TABLE */

.results-table-wrapper {
    padding: 0 15px;
}

#classReportTable {
    min-width: 950px;
    border-collapse: separate;
    border-spacing: 0;
}

#classReportTable thead th {
    background: #f7f9fc;
    color: #526174;
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .3px;
    padding: 14px 11px;
    border-bottom: 1px solid #e5eaf0;
    white-space: nowrap;
}

#classReportTable tbody td {
    padding: 13px 11px;
    border-bottom: 1px solid #edf0f4;
    font-size: 12px;
    white-space: nowrap;
}

#classReportTable tbody tr:hover {
    background: #f8fbff;
}

.checkbox-column {
    width: 45px;
}

#classReportTable .form-check-input {
    width: 17px;
    height: 17px;
    cursor: pointer;
}

.student-name {
    color: #243247;
    font-weight: 700;
}

.subject-heading small {
    display: block;
    color: #94a3b8;
    font-size: 10px;
    font-weight: 500;
    text-transform: none;
}

.mark-value {
    font-weight: 700;
    color: #334155;
}

.percentage-value {
    color: #087f75;
    font-weight: 700;
}

.grade-badge {
    display: inline-block;
    background: #edf4ff;
    color: #2459a6;
    padding: 5px 10px;
    border-radius: 6px;
    font-weight: 800;
}

.rank-badge {
    width: 25px;
    height: 25px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    font-weight: 800;
    font-size: 11px;
}

.rank-first {
    color: #9a6700;
    background: #fff1c2;
}

.rank-second {
    color: #475569;
    background: #e2e8f0;
}

.rank-third {
    color: #9a4c20;
    background: #ffeadb;
}

.results-footer {
    padding: 12px 20px;
    background: #fafbfd;
    border-top: 1px solid #edf0f4;
    color: #64748b;
    font-size: 11px;
}


/* EMPTY STATE */

.empty-state {
    padding: 55px 20px;
    text-align: center;
}

.empty-state-icon {
    width: 65px;
    height: 65px;
    margin: 0 auto 18px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #edf4ff;
    color: #2459a6;
    font-size: 25px;
}


/* REPORT CARD */

#reportCardsContainer {
    display: none !important;
}

.cbc-report-card {
    width: 100%;
    padding: 5mm;
    margin: 0 auto;
    background: #fff;
    color: #243247;
    font-family: Arial, Helvetica, sans-serif;
    font-size: 8px;
    box-sizing: border-box;
}


/* REPORT HEADER */

.cbc-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    padding-bottom: 9px;
    border-bottom: 3px solid #17365d;
}

.school-identity {
    display: flex;
    align-items: center;
    gap: 9px;
}

.school-logo {
    width: 43px;
    height: 43px;
    min-width: 43px;
    border-radius: 50%;
    background: #17365d;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}

.school-identity h2 {
    margin: 0;
    color: #17365d;
    font-size: 14px;
    font-weight: 900;
    text-transform: uppercase;
}

.school-motto {
    color: #0d9488;
    font-size: 8px;
    font-weight: 800;
    letter-spacing: 1.3px;
    margin-top: 3px;
}

.school-description {
    color: #64748b;
    font-size: 6.5px;
    font-weight: 700;
    letter-spacing: .6px;
}

.report-title {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 3px;
}

.report-type {
    background: #e7f5f3;
    color: #087f75;
    padding: 4px 7px;
    font-size: 7px;
    font-weight: 800;
}

.report-title h3 {
    margin: 2px 0;
    color: #17365d;
    font-size: 13px;
    font-weight: 900;
}

.report-title strong {
    color: #0d9488;
    font-size: 8px;
}

.report-title small {
    color: #64748b;
    font-size: 7px;
}


/* REPORT SECTIONS */

.report-section {
    margin-top: 9px;
}

.section-heading {
    display: flex;
    align-items: center;
    gap: 6px;
    padding-bottom: 4px;
    margin-bottom: 6px;
    border-bottom: 1px solid #dce4ed;
    color: #17365d;
    font-size: 8px;
    font-weight: 900;
    letter-spacing: .4px;
}

.section-heading > span {
    width: 17px;
    height: 17px;
    min-width: 17px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #0d9488;
    color: white;
    border-radius: 4px;
    font-size: 7px;
}


/* LEARNER DETAILS */

.learner-details {
    display: flex;
    gap: 9px;
    padding: 8px;
    border: 1px solid #dce4ed;
    border-radius: 5px;
    background: #f6f9fc;
}

.learner-avatar {
    width: 42px;
    height: 42px;
    min-width: 42px;
    background: #e0eeed;
    color: #0d9488;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 5px;
    font-size: 19px;
}

.learner-detail-content {
    flex: 1;
}

.learner-full-name {
    display: flex;
    flex-direction: column;
    gap: 2px;
    margin-bottom: 6px;
}

.learner-full-name small,
.learner-detail-grid small {
    color: #64748b;
    font-size: 6.5px;
    font-weight: 800;
}

.learner-full-name strong {
    color: #17365d;
    font-size: 10px;
}

.learner-detail-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 7px;
}

.learner-detail-grid > div {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.learner-detail-grid strong {
    color: #334155;
    font-size: 7.5px;
}


/* LEARNING AREA TABLE */

.report-table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
    font-size: 7.5px;
}

.report-table th {
    background: #17365d;
    color: white;
    border: 1px solid #17365d;
    padding: 6px 5px;
    text-align: left;
    font-size: 6.5px;
    font-weight: 800;
}

.report-table td {
    padding: 6px 5px;
    border: 1px solid #dce4ed;
    color: #334155;
    vertical-align: middle;
    line-height: 1.25;
}

.report-table tbody tr:nth-child(even) {
    background: #f7fafc;
}

.number-column {
    width: 9%;
}

.percentage-column {
    width: 20%;
}

.level-column {
    width: 35%;
}

.learning-area {
    color: #17365d !important;
    font-weight: 700;
}

.percentage-cell {
    font-weight: 800;
    color: #087f75 !important;
    white-space: nowrap;
}

.not-assessed {
    color: #94a3b8;
    font-style: italic;
    font-weight: 400;
}


/* ACHIEVEMENT BADGES */

.achievement-badge {
    display: inline-flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-width: 75px;
    padding: 4px 5px;
    border-radius: 4px;
    line-height: 1.2;
}

.achievement-badge strong {
    font-size: 10px;
    font-weight: 900;
}

.achievement-badge small {
    font-size: 5.8px;
    font-weight: 700;
    text-align: center;
}

.ee {
    background: #e8f7ee;
    color: #167344;
}

.me {
    background: #eaf2ff;
    color: #2459a6;
}

.ae {
    background: #fff5df;
    color: #a56b09;
}

.be {
    background: #fff0ef;
    color: #b33b35;
}


/* PERFORMANCE SUMMARY */

.performance-summary {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 6px;
    margin-top: 8px;
}

.performance-item {
    padding: 7px;
    border: 1px solid #dce4ed;
    border-radius: 4px;
    background: #f7fafc;
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.performance-item small {
    color: #64748b;
    font-size: 6px;
    font-weight: 800;
}

.performance-item strong {
    color: #17365d;
    font-size: 10px;
}

.performance-item strong span {
    color: #64748b;
    font-size: 7px;
}


/* ACHIEVEMENT GUIDE */

.achievement-guide {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 5px;
}

.guide-item {
    padding: 6px 4px;
    border-radius: 4px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 2px;
    text-align: center;
}

.guide-item strong {
    font-size: 11px;
    font-weight: 900;
}

.guide-item span {
    font-size: 8px;
    font-weight: 800;
}

.guide-item small {
    font-size: 5.8px;
    font-weight: 700;
}

.cbc-note {
    margin-top: 5px;
    color: #64748b;
    font-size: 6px;
    line-height: 1.4;
}


/* SIGNATURES */

.signature-area {
    display: grid;
    grid-template-columns: 1fr 75px 1fr;
    align-items: end;
    gap: 12px;
    margin-top: 13px;
}

.signature-block {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 3px;
    text-align: center;
}

.signature-line {
    width: 100%;
    height: 19px;
    border-bottom: 1px solid #64748b;
}

.signature-block strong {
    color: #17365d;
    font-size: 7px;
}

.signature-block small {
    color: #64748b;
    font-size: 6px;
}

.stamp-block {
    display: flex;
    justify-content: center;
}

.stamp-circle {
    width: 55px;
    height: 55px;
    border: 1px dashed #94a3b8;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center;
    color: #94a3b8;
    font-size: 7px;
    font-weight: 800;
}


/* FOOTER */

.cbc-footer {
    display: flex;
    justify-content: space-between;
    gap: 5px;
    margin-top: 10px;
    padding-top: 5px;
    border-top: 2px solid #17365d;
    color: #64748b;
    font-size: 6px;
    font-weight: 700;
}


/* RESPONSIVE SCREEN */

@media (max-width: 768px) {

    .results-heading,
    .selection-toolbar {
        align-items: flex-start;
        flex-direction: column;
    }

    .selection-actions {
        width: 100%;
    }

    .learner-detail-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .achievement-guide {
        grid-template-columns: repeat(2, 1fr);
    }

}

</style>
@endpush


{{-- =====================================================
    LEARNER SELECTION AND PRINTING
===================================================== --}}

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const selectAllCheckbox = document.getElementById('selectAllCheckbox');
    const selectAllBtn = document.getElementById('selectAllBtn');
    const clearSelectionBtn = document.getElementById('clearSelectionBtn');
    const printSelectedBtn = document.getElementById('printSelectedBtn');
    const selectedCount = document.getElementById('selectedCount');

    const studentCheckboxes = Array.from(
        document.querySelectorAll('.student-checkbox')
    );


    function getSelectedStudents() {
        return studentCheckboxes.filter(function (checkbox) {
            return checkbox.checked;
        });
    }


    function updateSelection() {

        const selected = getSelectedStudents();
        const total = studentCheckboxes.length;

        if (selectedCount) {
            selectedCount.textContent = selected.length + ' selected';
        }

        if (printSelectedBtn) {
            printSelectedBtn.disabled = selected.length === 0;
        }

        if (selectAllCheckbox) {
            selectAllCheckbox.checked =
                total > 0 && selected.length === total;

            selectAllCheckbox.indeterminate =
                selected.length > 0 && selected.length < total;
        }
    }


    // Select all using the table checkbox.
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function () {

            studentCheckboxes.forEach(function (checkbox) {
                checkbox.checked = selectAllCheckbox.checked;
            });

            updateSelection();
        });
    }


    // Select all using the button.
    if (selectAllBtn) {
        selectAllBtn.addEventListener('click', function () {

            studentCheckboxes.forEach(function (checkbox) {
                checkbox.checked = true;
            });

            updateSelection();
        });
    }


    // Clear all selections.
    if (clearSelectionBtn) {
        clearSelectionBtn.addEventListener('click', function () {

            studentCheckboxes.forEach(function (checkbox) {
                checkbox.checked = false;
            });

            updateSelection();
        });
    }


    // Update the count when individual checkboxes change.
    studentCheckboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', updateSelection);
    });


    // =================================================
    // PRINT SELECTED REPORT CARDS
    // =================================================

    if (printSelectedBtn) {

        printSelectedBtn.addEventListener('click', function () {

            const selected = getSelectedStudents();

            if (selected.length === 0) {
                return;
            }

            const selectedCards = [];

            selected.forEach(function (checkbox) {

                const reportCard = document.getElementById(
                    'report-card-' + checkbox.value
                );

                if (reportCard) {
                    selectedCards.push(reportCard.outerHTML);
                }

            });


            if (selectedCards.length === 0) {
                return;
            }


            // Open a clean print window.
            const printWindow = window.open('', '_blank');

            if (!printWindow) {
                alert('Please allow pop-ups for this website to print report cards.');
                return;
            }


            // Copy existing stylesheets and inline styles.
            const copiedStyles = Array.from(
                document.querySelectorAll('link[rel="stylesheet"], style')
            ).map(function (element) {
                return element.outerHTML;
            }).join('\n');


            // Print-specific stylesheet.
            const printStyles = `
                @page {
                    size: A4 portrait;
                    margin: 5mm;
                }

                * {
                    box-sizing: border-box !important;
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }

                html,
                body {
                    margin: 0 !important;
                    padding: 0 !important;
                    background: #ffffff !important;
                    font-family: Arial, Helvetica, sans-serif !important;
                }

                #reportCardsContainer {
                    display: block !important;
                }

                .cbc-report-card {
                    display: block !important;
                    width: 100% !important;
                    min-height: 0 !important;
                    height: auto !important;
                    max-height: none !important;
                    overflow: visible !important;
                    padding: 4mm !important;
                    margin: 0 !important;
                    background: #ffffff !important;
                    border: none !important;
                    box-shadow: none !important;
                    page-break-after: always !important;
                    break-after: page !important;
                }

                .cbc-report-card:last-child {
                    page-break-after: auto !important;
                    break-after: auto !important;
                }

                .report-table {
                    width: 100% !important;
                    border-collapse: collapse !important;
                    table-layout: fixed !important;
                }

                .report-table th,
                .report-table td {
                    overflow-wrap: break-word !important;
                }

                .report-table th {
                    background: #17365d !important;
                    color: #ffffff !important;
                }

                .ee {
                    background: #e8f7ee !important;
                    color: #167344 !important;
                }

                .me {
                    background: #eaf2ff !important;
                    color: #2459a6 !important;
                }

                .ae {
                    background: #fff5df !important;
                    color: #a56b09 !important;
                }

                .be {
                    background: #fff0ef !important;
                    color: #b33b35 !important;
                }

                .cbc-header,
                .learner-details,
                .performance-summary,
                .achievement-guide,
                .signature-area,
                .cbc-footer {
                    break-inside: avoid !important;
                    page-break-inside: avoid !important;
                }

                .report-section {
                    break-inside: avoid !important;
                    page-break-inside: avoid !important;
                }

                .report-table tr {
                    break-inside: avoid !important;
                    page-break-inside: avoid !important;
                }
            `;


            printWindow.document.open();

            printWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <meta charset="UTF-8">
                    <meta name="viewport" content="width=device-width, initial-scale=1.0">
                    <title>Learner Report Cards</title>

                    ${copiedStyles}

                    <style>
                        ${printStyles}
                    </style>
                </head>

                <body>
                    <div id="reportCardsContainer">
                        ${selectedCards.join('')}
                    </div>
                </body>
                </html>
            `);

            printWindow.document.close();


            // Print after the document and styles have loaded.
            let printStarted = false;

            const startPrinting = function () {

                if (printStarted) {
                    return;
                }

                printStarted = true;

                printWindow.focus();

                setTimeout(function () {
                    printWindow.print();
                }, 500);

            };

            printWindow.addEventListener('load', startPrinting, {
                once: true
            });

            // Fallback for browsers where the load event fires before listener registration.
            setTimeout(function () {
                if (printWindow.document.readyState === 'complete') {
                    startPrinting();
                }
            }, 700);


            // Close the temporary window after printing.
            printWindow.addEventListener('afterprint', function () {
                printWindow.close();
            });

        });

    }


    updateSelection();

});
</script>
@endpush
