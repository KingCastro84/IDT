@extends('admin.layouts.admin')
@section('title', isset($applicant) ? 'Edit Record - IDReady Admin' : 'New Record - IDReady Admin')

@section('content')
<div class="admin-page-heading d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">{{ isset($applicant) ? 'Edit Record' : 'New Record' }}</h1>
        <span class="lead">{{ isset($applicant) ? 'Update applicant record details' : 'Register a new applicant record' }}</span>
    </div>
    <a href="{{ route('admin.records') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-2"></i>Back</a>
</div>

<div class="admin-card">
    <div class="admin-card-body">
        <form method="POST" action="{{ isset($applicant) ? route('admin.records.update', $applicant) : route('admin.records.store') }}">
            @csrf
            @if(isset($applicant)) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">National ID Number <span class="text-danger">*</span></label>
                    <input type="text" name="national_id_number" class="form-control @error('national_id_number') is-invalid @enderror" value="{{ old('national_id_number', $applicant->national_id_number ?? '') }}" required maxlength="20">
                    @error('national_id_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Applicant Name <span class="text-danger">*</span></label>
                    <input type="text" name="applicant_name" class="form-control @error('applicant_name') is-invalid @enderror" value="{{ old('applicant_name', $applicant->applicant_name ?? '') }}" required>
                    @error('applicant_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $applicant->email ?? '') }}">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Phone Number</label>
                    <input type="text" name="phone_number" class="form-control @error('phone_number') is-invalid @enderror" value="{{ old('phone_number', $applicant->phone_number ?? '') }}" maxlength="15">
                    @error('phone_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror">
                        <option value="pending" {{ old('status', $applicant->status ?? '') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ old('status', $applicant->status ?? '') == 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="processing" {{ old('status', $applicant->status ?? '') == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="ready" {{ old('status', $applicant->status ?? '') == 'ready' ? 'selected' : '' }}>Ready</option>
                        <option value="collected" {{ old('status', $applicant->status ?? '') == 'collected' ? 'selected' : '' }}>Collected</option>
                        <option value="rejected" {{ old('status', $applicant->status ?? '') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Registration Center <span class="text-danger">*</span></label>
                    <input type="text" name="registration_center" class="form-control @error('registration_center') is-invalid @enderror" value="{{ old('registration_center', $applicant->registration_center ?? '') }}" required>
                    @error('registration_center') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Application Date <span class="text-danger">*</span></label>
                    <input type="date" name="application_date" class="form-control @error('application_date') is-invalid @enderror" value="{{ old('application_date', $applicant->application_date ?? '') }}" required>
                    @error('application_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Collection Location</label>
                    <input type="text" name="collection_location" class="form-control @error('collection_location') is-invalid @enderror" value="{{ old('collection_location', $applicant->collection_location ?? '') }}">
                    @error('collection_location') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" rows="3">{{ old('notes', $applicant->notes ?? '') }}</textarea>
                    @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-2"></i>{{ isset($applicant) ? 'Update Record' : 'Create Record' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
