@extends('admin.layouts.admin')
@section('title', 'Profile - IDReady Admin')

@section('styles')
<style>
    .profile-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        align-items: start;
    }
    .profile-module {
        background: rgba(5, 20, 36, 0.6);
        backdrop-filter: blur(12px) saturate(1.2);
        border: 1px solid var(--glass-border);
        border-radius: var(--radius);
        overflow: hidden;
    }
    .profile-module-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.9rem 1.25rem;
        border-bottom: 1px solid var(--navy-stroke);
        background: rgba(1, 15, 31, 0.4);
    }
    .profile-module-header h5 {
        margin: 0;
        font-weight: 700;
        font-size: 0.85rem;
        color: var(--text-primary);
        letter-spacing: 0.3px;
    }
    .profile-module-header .profile-id {
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.55rem;
        color: var(--teal);
        opacity: 0.5;
        letter-spacing: 0.5px;
    }
    .profile-module-body { padding: 1.25rem; }
    .profile-meta {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        margin-bottom: 1.25rem;
    }
    .profile-meta-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.6rem 0.75rem;
        border: 1px solid var(--navy-border);
        border-radius: var(--radius-sm);
        font-size: 0.78rem;
    }
    .profile-meta-row .k { color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; font-size: 0.62rem; font-weight: 600; }
    .profile-meta-row .v { color: var(--text-primary); font-weight: 600; }
    .profile-danger {
        border-color: rgba(244, 63, 94, 0.3);
        background: rgba(244, 63, 94, 0.04);
    }
    .profile-danger .profile-module-header {
        border-bottom-color: rgba(244, 63, 94, 0.2);
        background: rgba(244, 63, 94, 0.05);
    }
    .profile-danger .profile-module-header h5 { color: var(--rose); }
    @media (max-width: 991.98px) {
        .profile-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Account Profile</h1>
        <span class="text-muted small">Manage your account details and credentials</span>
    </div>
    <span class="font-monospace text-success small">
        <span class="status-dot live" style="width:6px;height:6px;"></span> ACCOUNT ACTIVE
    </span>
</div>

<div class="profile-grid">
    <!-- Profile information -->
    <div class="profile-module">
        <div class="profile-module-header">
            <h5><i class="bi bi-person-gear me-2" style="color:var(--cyan)"></i>Profile Information</h5>
            <span class="profile-id">PROF-01 · INFO</span>
        </div>
        <div class="profile-module-body">
            <div class="profile-meta">
                <div class="profile-meta-row">
                    <span class="k">Role</span>
                    <span class="v"><span class="badge-status {{ $user->role }}">{{ ucfirst($user->role) }}</span></span>
                </div>
                <div class="profile-meta-row">
                    <span class="k">Username</span>
                    <span class="v mono">{{ $user->username }}</span>
                </div>
                <div class="profile-meta-row">
                    <span class="k">Member Since</span>
                    <span class="v">{{ $user->created_at->format('d M Y') }}</span>
                </div>
            </div>

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div class="alert alert-warning small mt-3 mb-0">
                        Your email address is unverified.
                        <a class="link-primary" href="{{ route('verification.send') }}" onclick="event.preventDefault(); document.getElementById('resend-verification-form').submit();">Click here to re-send the verification email.</a>
                    </div>
                    <form id="resend-verification-form" method="POST" action="{{ route('verification.send') }}" class="d-none">@csrf</form>
                @endif
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check2-circle me-2"></i>Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Danger zone -->
    <div class="profile-module profile-danger">
        <div class="profile-module-header">
            <h5><i class="bi bi-shield-exclamation me-2"></i>Danger Zone</h5>
            <span class="profile-id">PROF-02 · DELETE</span>
        </div>
        <div class="profile-module-body">
            <p class="text-muted small mb-3">
                Deleting your account permanently removes your access and all related activity records. This action cannot be undone.
            </p>
            <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Are you sure you want to permanently delete your account?');">
                @csrf
                @method('DELETE')
                <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                <input type="password" name="password" class="form-control @error('password', 'userDeletion') is-invalid @enderror" placeholder="Enter your password">
                @error('password', 'userDeletion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div class="mt-3">
                    <button type="submit" class="btn btn-outline-danger w-100">
                        <i class="bi bi-trash3 me-2"></i>Delete Account
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
