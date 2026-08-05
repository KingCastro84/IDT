@extends('admin.layouts.admin')
@section('title', 'Dashboard - IDReady Admin')

@section('content')
<div class="admin-page-heading d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Dashboard</h1>
        <span class="lead">Command overview · operational metrics</span>
    </div>
    <span class="text-muted small">{{ now()->format('l, F j, Y') }}</span>
</div>

<!-- Stats Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-4 col-lg-2">
        <div class="admin-card">
            <div class="admin-card-body text-center">
                <div class="admin-card-icon text-primary"><i class="bi bi-database"></i></div>
                <div class="admin-card-number" data-count="{{ $stats['total'] }}">{{ $stats['total'] }}</div>
                <div class="admin-card-label">Total Records</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="admin-card">
            <div class="admin-card-body text-center">
                <div class="admin-card-icon text-warning"><i class="bi bi-hourglass-split"></i></div>
                <div class="admin-card-number" data-count="{{ $stats['pending'] }}">{{ $stats['pending'] }}</div>
                <div class="admin-card-label">Pending</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="admin-card">
            <div class="admin-card-body text-center">
                <div class="admin-card-icon text-info"><i class="bi bi-gear"></i></div>
                <div class="admin-card-number" data-count="{{ $stats['processing'] }}">{{ $stats['processing'] }}</div>
                <div class="admin-card-label">Processing</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="admin-card">
            <div class="admin-card-body text-center">
                <div class="admin-card-icon text-success"><i class="bi bi-check-circle"></i></div>
                <div class="admin-card-number" data-count="{{ $stats['ready'] }}">{{ $stats['ready'] }}</div>
                <div class="admin-card-label">Ready</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="admin-card">
            <div class="admin-card-body text-center">
                <div class="admin-card-icon text-secondary"><i class="bi bi-box"></i></div>
                <div class="admin-card-number" data-count="{{ $stats['collected'] }}">{{ $stats['collected'] }}</div>
                <div class="admin-card-label">Collected</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="admin-card">
            <div class="admin-card-body text-center">
                <div class="admin-card-icon text-danger"><i class="bi bi-x-circle"></i></div>
                <div class="admin-card-number" data-count="{{ $stats['rejected'] }}">{{ $stats['rejected'] }}</div>
                <div class="admin-card-label">Rejected</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Records -->
    <div class="col-lg-6">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5 class="mb-0">Recent Records</h5>
                <a href="{{ route('admin.records') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="admin-card-body p-0">
                <div class="table-responsive">
                    <table class="table admin-table mb-0">
                        <thead>
                            <tr>
                                <th>ID #</th>
                                <th>Name</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentApplicants as $applicant)
                            <tr>
                                <td><span class="mono">{{ $applicant->national_id_number }}</span></td>
                                <td>{{ $applicant->applicant_name }}</td>
                                <td><span class="status-badge status-{{ $applicant->status }}">{{ ucfirst($applicant->status) }}</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-muted text-center">No records yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="col-lg-6">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5 class="mb-0">Recent Activity</h5>
            </div>
            <div class="admin-card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($recentLogs as $log)
                    <div class="list-group-item admin-activity-item">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <strong>{{ $log->admin->name ?? 'Unknown' }}</strong>
                                <span class="text-muted">{{ str_replace('_', ' ', $log->action) }}</span>
                                @if($log->resource_type)
                                <small class="d-block text-muted">{{ $log->resource_type }} #{{ $log->resource_id }}</small>
                                @endif
                            </div>
                            <small class="text-muted text-nowrap">{{ $log->created_at->diffForHumans() }}</small>
                        </div>
                    </div>
                    @empty
                    <div class="list-group-item text-muted text-center">No activity yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
