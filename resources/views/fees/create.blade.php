
@extends('layouts.dashboard')

@section('title', 'Create Fee')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.fees.index') }}">Fees</a>
    </li>
    <li class="breadcrumb-item active">Create Fee</li>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="page-card">

                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div>
                        <h6 class="fw-bold mb-1" style="color:#1e293b">
                            Create Fee
                        </h6>
                        <small class="text-muted">
                            Assign a fee to a learner.
                        </small>
                    </div>

                    <a href="{{ route('dashboard.fees.index') }}"
                       class="btn btn-sm btn-primary">
                        <i class="fas fa-arrow-left me-1"></i>Back
                    </a>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Please correct the following errors:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('dashboard.fees.store') }}" method="POST">
                    @csrf

                    {{-- Learner --}}
                    <div class="mb-3">
                        <label for="student_id" class="form-label fw-semibold">
                            Learner <span class="text-danger">*</span>
                        </label>

                        <select name="student_id" id="student_id"
                                class="form-select @error('student_id') is-invalid @enderror"
                                required>
                            <option value="">Select Learner</option>

                            @foreach ($students as $student)
                                <option value="{{ $student->id }}"
                                    {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                    {{ $student->user->name ?? 'Unnamed Learner' }}
                                    ({{ $student->admission_number }})
                                </option>
                            @endforeach
                        </select>

                        @error('student_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Fee Type --}}
                    <div class="mb-3">
                        <label for="fee_type_id" class="form-label fw-semibold">
                            Fee Type <span class="text-danger">*</span>
                        </label>

                        <select name="fee_type_id" id="fee_type_id"
                                class="form-select @error('fee_type_id') is-invalid @enderror"
                                required>
                            <option value="">Select Fee Type</option>

                            @foreach ($feeTypes as $feeType)
                                <option value="{{ $feeType->id }}"
                                    {{ old('fee_type_id') == $feeType->id ? 'selected' : '' }}>
                                    {{ $feeType->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('fee_type_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Amount --}}
                    <div class="mb-3">
                        <label for="amount" class="form-label fw-semibold">
                            Amount (KES) <span class="text-danger">*</span>
                        </label>

                        <input type="number" name="amount" id="amount"
                               class="form-control @error('amount') is-invalid @enderror"
                               value="{{ old('amount') }}"
                               min="0" step="0.01" required>

                        @error('amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Fee Period --}}
                    <div class="mb-3">
                        <label for="month" class="form-label fw-semibold">
                            Fee Period
                        </label>

                        <input type="text" name="month" id="month"
                               class="form-control @error('month') is-invalid @enderror"
                               value="{{ old('month') }}"
                               placeholder="e.g. Term 1 - 2027">

                        @error('month')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Due Date --}}
                    <div class="mb-3">
                        <label for="due_date" class="form-label fw-semibold">
                            Due Date <span class="text-danger">*</span>
                        </label>

                        <input type="date" name="due_date" id="due_date"
                               class="form-control @error('due_date') is-invalid @enderror"
                               value="{{ old('due_date') }}" required>

                        @error('due_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        {{-- Discount --}}
                        <div class="col-md-6 mb-3">
                            <label for="discount" class="form-label fw-semibold">
                                Discount (KES)
                            </label>

                            <input type="number" name="discount" id="discount"
                                   class="form-control"
                                   value="{{ old('discount', 0) }}"
                                   min="0" step="0.01">
                        </div>

                        {{-- Fine --}}
                        <div class="col-md-6 mb-3">
                            <label for="fine" class="form-label fw-semibold">
                                Fine (KES)
                            </label>

                            <input type="number" name="fine" id="fine"
                                   class="form-control"
                                   value="{{ old('fine', 0) }}"
                                   min="0" step="0.01">
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('dashboard.fees.index') }}"
                           class="btn btn-light">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Create Fee
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
@endsection
