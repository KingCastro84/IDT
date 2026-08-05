@extends('admin.layouts.admin')
@section('title', 'Records - IDReady Admin')

@section('content')
<div class="admin-page-heading d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Records</h1>
        <span class="lead">Archival registry · applicant records</span>
    </div>
    <a href="{{ route('admin.records.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>New Record
    </a>
</div>

<!-- Search / Filter -->
<div class="admin-card mb-4">
    <div class="admin-card-body">
        <form method="GET" action="{{ route('admin.records') }}" class="row g-2">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Search by ID number, name, or email..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="ready" {{ request('status') == 'ready' ? 'selected' : '' }}>Ready</option>
                    <option value="collected" {{ request('status') == 'collected' ? 'selected' : '' }}>Collected</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-outline-primary w-100"><i class="bi bi-search me-2"></i>Filter</button>
            </div>
        </form>
    </div>
</div>

<!-- Records Table -->
<div class="admin-card">
    <div class="admin-card-body p-0">
        <div class="table-responsive">
            <table class="table admin-table mb-0">
                <thead>
                    <tr>
                        <th>ID #</th>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>Center</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($applicants as $applicant)
                    <tr>
                        <td><span class="mono">{{ $applicant->national_id_number }}</span></td>
                        <td>{{ $applicant->applicant_name }}</td>
                        <td>
                            <small>
                                @if($applicant->email)<div>{{ $applicant->email }}</div>@endif
                                @if($applicant->phone_number)<div>{{ $applicant->phone_number }}</div>@endif
                            </small>
                        </td>
                        <td>{{ $applicant->registration_center }}</td>
                        <td>{{ $applicant->application_date?->format('d M Y') }}</td>
                        <td><span class="status-badge status-{{ $applicant->status }}">{{ ucfirst($applicant->status) }}</span></td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.records.edit', $applicant) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('admin.records.destroy', $applicant) }}" onsubmit="return confirm('Delete this record?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($applicants->hasPages())
    <div class="admin-card-footer">
        {{ $applicants->links() }}
    </div>
    @endif
</div>
@endsection
