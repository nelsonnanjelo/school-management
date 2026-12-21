
@extends('layouts.dashboard')

@section('title', 'Attendance')

@section('breadcrumb')
    <li class="breadcrumb-item active">Attendance</li>
@endsection

@section('content')

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1 text-dark">Attendance</h4>
            <p class="text-muted mb-0 small">
                Monitor and manage daily student attendance records.
            </p>
        </div>

        @can('mark attendance')
            <a href="{{ route('dashboard.attendance.mark') }}"
                class="btn btn-success px-3 py-2 shadow-sm">
                <i class="fas fa-clipboard-check me-2"></i>
                Mark Attendance
            </a>
        @endcan
    </div>

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small fw-semibold mb-2">Present Today</p>
                            <h3 class="fw-bold text-dark mb-0">
                                {{ $summary['present'] }}
                            </h3>
                            <small class="text-success">
                                <i class="fas fa-check-circle me-1"></i>Present
                            </small>
                        </div>
                        <div class="rounded-3 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center"
                            style="width:48px;height:48px;">
                            <i class="fas fa-user-check fs-5"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small fw-semibold mb-2">Absent Today</p>
                            <h3 class="fw-bold text-dark mb-0">
                                {{ $summary['absent'] }}
                            </h3>
                            <small class="text-danger">
                                <i class="fas fa-times-circle me-1"></i>Absent
                            </small>
                        </div>
                        <div class="rounded-3 bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center"
                            style="width:48px;height:48px;">
                            <i class="fas fa-user-times fs-5"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small fw-semibold mb-2">Late Today</p>
                            <h3 class="fw-bold text-dark mb-0">
                                {{ $summary['late'] }}
                            </h3>
                            <small class="text-warning">
                                <i class="fas fa-clock me-1"></i>Late arrivals
                            </small>
                        </div>
                        <div class="rounded-3 bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center"
                            style="width:48px;height:48px;">
                            <i class="fas fa-clock fs-5"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small fw-semibold mb-2">Half Day</p>
                            <h3 class="fw-bold text-dark mb-0">
                                {{ $summary['half_day'] }}
                            </h3>
                            <small class="text-primary">
                                <i class="fas fa-calendar-day me-1"></i>Half-day attendance
                            </small>
                        </div>
                        <div class="rounded-3 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center"
                            style="width:48px;height:48px;">
                            <i class="fas fa-calendar-alt fs-5"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Attendance Filters --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3 p-md-4">

            <div class="d-flex align-items-center gap-2 mb-3">
                <i class="fas fa-filter text-success"></i>
                <h6 class="fw-bold text-dark mb-0">Filter Attendance</h6>
            </div>

            <form method="GET" class="row g-3 align-items-end">

                <div class="col-lg-4 col-md-6">
                    <label class="form-label small fw-semibold text-secondary">
                        Attendance Date
                    </label>
                    <input type="date"
                        name="date"
                        class="form-control"
                        value="{{ $date }}">
                </div>

                <div class="col-lg-4 col-md-6">
                    <label class="form-label small fw-semibold text-secondary">
                        Select Class
                    </label>
                    <select name="class_id" class="form-select">
                        <option value="">All Classes</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}"
                                {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                {{ $class->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-4 d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-search me-2"></i>Apply Filters
                    </button>

                    <a href="{{ route('dashboard.attendance.report') }}"
                        class="btn btn-outline-success px-3">
                        <i class="fas fa-chart-bar me-2"></i>Monthly Report
                    </a>
                </div>

            </form>
        </div>
    </div>

    {{-- Attendance Records --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white border-bottom py-3 px-3 px-md-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h6 class="fw-bold text-dark mb-1">Attendance Records</h6>
                    <small class="text-muted">
                        {{ \Carbon\Carbon::parse($date)->format('l, d F Y') }}
                    </small>
                </div>

                <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary px-3 py-2">
                    {{ $attendances->total() }} Records
                </span>
            </div>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 text-secondary small fw-semibold">#</th>
                            <th class="py-3 text-secondary small fw-semibold">STUDENT</th>
                            <th class="py-3 text-secondary small fw-semibold">CLASS / SECTION</th>
                            <th class="py-3 text-secondary small fw-semibold">DATE</th>
                            <th class="py-3 text-secondary small fw-semibold">STATUS</th>
                            <th class="py-3 text-secondary small fw-semibold">REMARKS</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($attendances as $i => $att)

                            <tr>
                                <td class="ps-4 text-muted small">
                                    {{ $attendances->firstItem() + $i }}
                                </td>

                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ $att->student->user->photo_url }}"
                                            class="rounded-circle border"
                                            style="width:40px;height:40px;object-fit:cover;">

                                        <div>
                                            <div class="fw-semibold text-dark small">
                                                {{ $att->student->user->name }}
                                            </div>
                                            <small class="text-muted">Student</small>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="fw-medium text-dark small">
                                        {{ $att->class->name ?? '-' }}
                                    </div>
                                    <small class="text-muted">
                                        {{ $att->section->name ?? '-' }}
                                    </small>
                                </td>

                                <td class="text-muted small">
                                    {{ \Carbon\Carbon::parse($att->date)->format('d M Y') }}
                                </td>

                                <td>
                                    @if($att->status === 'present')
                                        <span class="badge rounded-pill bg-success bg-opacity-10 text-success px-3 py-2">
                                            <i class="fas fa-check-circle me-1"></i>Present
                                        </span>
                                    @elseif($att->status === 'absent')
                                        <span class="badge rounded-pill bg-danger bg-opacity-10 text-danger px-3 py-2">
                                            <i class="fas fa-times-circle me-1"></i>Absent
                                        </span>
                                    @elseif($att->status === 'late')
                                        <span class="badge rounded-pill bg-warning bg-opacity-10 text-dark px-3 py-2">
                                            <i class="fas fa-clock me-1"></i>Late
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-secondary bg-opacity-10 text-secondary px-3 py-2">
                                            <i class="fas fa-calendar-day me-1"></i>Half Day
                                        </span>
                                    @endif
                                </td>

                                <td class="text-muted small">
                                    {{ $att->remarks ?? '-' }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="mb-3">
                                        <i class="fas fa-clipboard-list fa-3x text-secondary opacity-50"></i>
                                    </div>
                                    <h6 class="fw-semibold text-dark">No attendance records found</h6>
                                    <p class="text-muted small mb-0">
                                        No attendance has been marked for this date.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

        </div>

        {{-- Pagination --}}
        @if($attendances->hasPages())
            <div class="card-footer bg-white border-top py-3 px-4">
                {{ $attendances->withQueryString()->links() }}
            </div>
        @endif

    </div>

@endsection
