@extends('admin.layouts.admin')
@section('title', 'Data Seeder - IDReady Admin')

@section('styles')
<style>
    .seeder-hero {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 1.5rem;
    }
    .seeder-hero .seeder-status {
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.6rem;
        letter-spacing: 1px;
        color: var(--emerald);
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }
    .seeder-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        align-items: start;
    }
    .seeder-module {
        background: rgba(5, 20, 36, 0.6);
        backdrop-filter: blur(12px) saturate(1.2);
        border: 1px solid var(--glass-border);
        border-radius: var(--radius);
        overflow: hidden;
    }
    .seeder-module-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.9rem 1.25rem;
        border-bottom: 1px solid var(--navy-stroke);
        background: rgba(1, 15, 31, 0.4);
    }
    .seeder-module-header h5 {
        margin: 0;
        font-weight: 700;
        font-size: 0.85rem;
        color: var(--text-primary);
        letter-spacing: 0.3px;
    }
    .seeder-module-header .seeder-id {
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.55rem;
        color: var(--teal);
        opacity: 0.5;
        letter-spacing: 0.5px;
    }
    .seeder-module-body { padding: 1.25rem; }
    .seeder-mode-option {
        display: flex;
        align-items: flex-start;
        gap: 0.7rem;
        padding: 0.75rem;
        border: 1px solid var(--navy-border);
        border-radius: var(--radius-sm);
        cursor: pointer;
        transition: all 0.2s ease;
        margin-bottom: 0.5rem;
    }
    .seeder-mode-option:hover { border-color: rgba(14, 165, 233, 0.3); }
    .seeder-mode-option.selected {
        border-color: var(--cyan);
        background: rgba(14, 165, 233, 0.06);
        box-shadow: 0 0 12px rgba(14, 165, 233, 0.08);
    }
    .seeder-mode-option input { margin-top: 0.25rem; accent-color: var(--cyan); }
    .seeder-mode-option .mode-title { font-size: 0.82rem; font-weight: 600; color: var(--text-primary); }
    .seeder-mode-option .mode-desc { font-size: 0.7rem; color: var(--text-muted); }
    .seeder-count {
        display: none;
        padding: 0.75rem;
        border: 1px dashed rgba(14, 165, 233, 0.25);
        border-radius: var(--radius-sm);
        margin-top: 0.5rem;
        animation: seederFade 0.3s ease;
    }
    .seeder-count.show { display: block; }
    .seeder-lock-banner {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        padding: 0.7rem 1rem;
        background: rgba(245, 158, 11, 0.08);
        border: 1px solid rgba(245, 158, 11, 0.2);
        border-radius: var(--radius-sm);
        font-size: 0.75rem;
        color: var(--amber);
        margin-bottom: 1rem;
    }
    .seeder-stats {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 0.75rem;
        margin-bottom: 1.5rem;
    }
    .seeder-stat {
        background: rgba(5, 20, 36, 0.6);
        border: 1px solid var(--navy-border);
        border-radius: var(--radius-sm);
        padding: 0.9rem 1rem;
        text-align: center;
    }
    .seeder-stat .val {
        font-size: 1.3rem;
        font-weight: 800;
        color: var(--text-primary);
        font-variant-numeric: tabular-nums;
    }
    .seeder-stat .lbl {
        font-size: 0.62rem;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.6px;
        font-weight: 600;
        margin-top: 0.2rem;
    }
    @keyframes seederFade {
        from { opacity: 0; transform: translateY(-4px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @media (max-width: 991.98px) {
        .seeder-grid { grid-template-columns: 1fr; }
        .seeder-stats { grid-template-columns: repeat(2, 1fr); }
    }
</style>
@endsection

@section('content')
<div class="seeder-hero">
    <div>
        <h1 class="h3 mb-1">Data Seeder</h1>
        <span class="text-muted small">Web-based seeding protocol — same modes as the interactive terminal</span>
    </div>
    <span class="seeder-status"><span class="status-dot live" style="width:6px;height:6px;"></span> SEED-PROTOCOL ACTIVE · v2.0</span>
</div>

<!-- Stats -->
<div class="seeder-stats">
    <div class="seeder-stat">
        <div class="val">{{ $stats['users'] }}</div>
        <div class="lbl">Users</div>
    </div>
    <div class="seeder-stat">
        <div class="val">{{ $stats['applicants'] }}</div>
        <div class="lbl">Applicants</div>
    </div>
    <div class="seeder-stat">
        <div class="val" style="color:var(--rose)">{{ $stats['superadmins'] }}</div>
        <div class="lbl">Superadmins</div>
    </div>
    <div class="seeder-stat">
        <div class="val" style="color:var(--amber)">{{ $stats['admins'] }}</div>
        <div class="lbl">Admins</div>
    </div>
    <div class="seeder-stat">
        <div class="val" style="color:var(--cyan)">{{ $stats['staff'] }}</div>
        <div class="lbl">Staff</div>
    </div>
</div>

<div class="seeder-grid">
    <!-- USER SEEDER -->
    <div class="seeder-module">
        <div class="seeder-module-header">
            <h5><i class="bi bi-person-plus me-2" style="color:var(--cyan)"></i>User Creation Terminal</h5>
            <span class="seeder-id">SEC-USER · MOD-01</span>
        </div>
        <div class="seeder-module-body">
            @if(!auth()->user()->isSuperAdmin())
                <div class="seeder-lock-banner">
                    <i class="bi bi-lock-fill"></i>
                    <span>Superadmin privileges required to deploy users via web. Use the terminal or contact a superadmin.</span>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.seed.user') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="e.g. Jane Doe" @if(!auth()->user()->isSuperAdmin()) disabled @endif>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Username <span class="text-danger">*</span></label>
                        <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username') }}" placeholder="letters, numbers, _ . -" @if(!auth()->user()->isSuperAdmin()) disabled @endif>
                        @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="user@idready.go.ke" @if(!auth()->user()->isSuperAdmin()) disabled @endif>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Min 8 characters" @if(!auth()->user()->isSuperAdmin()) disabled @endif>
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror" placeholder="Repeat password" @if(!auth()->user()->isSuperAdmin()) disabled @endif>
                        @error('password_confirmation') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">Role <span class="text-danger">*</span></label>
                        <select name="role" class="form-select @error('role') is-invalid @enderror" @if(!auth()->user()->isSuperAdmin()) disabled @endif>
                            <option value="superadmin" {{ old('role') == 'superadmin' ? 'selected' : '' }}>Superadmin</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="staff" {{ old('role') == 'staff' ? 'selected' : '' }}>Staff</option>
                        </select>
                        @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary w-100" @if(!auth()->user()->isSuperAdmin()) disabled @endif>
                        <i class="bi bi-rocket-takeoff me-2"></i>Deploy User
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- APPLICANT SEEDER -->
    <div class="seeder-module">
        <div class="seeder-module-header">
            <h5><i class="bi bi-database-add me-2" style="color:var(--teal)"></i>Applicant Seed Module</h5>
            <span class="seeder-id">SEC-APP · MOD-02</span>
        </div>
        <div class="seeder-module-body">
            <form method="POST" action="{{ route('admin.seed.applicants') }}" id="applicantSeedForm">
                @csrf
                <label class="form-label d-block">Seed Mode <span class="text-danger">*</span></label>

                <label class="seeder-mode-option {{ old('mode') == 'curated' || !old('mode') ? 'selected' : '' }}">
                    <input type="radio" name="mode" value="curated" {{ old('mode') == 'curated' || !old('mode') ? 'checked' : '' }}>
                    <span>
                        <span class="mode-title d-block">Curated Sample (5)</span>
                        <span class="mode-desc">Seeds the 5 pre-defined reference records with Kenyan sample data. Skips existing ID numbers.</span>
                    </span>
                </label>

                <label class="seeder-mode-option {{ old('mode') == 'random' ? 'selected' : '' }}">
                    <input type="radio" name="mode" value="random" {{ old('mode') == 'random' ? 'checked' : '' }}>
                    <span>
                        <span class="mode-title d-block">Random Generated</span>
                        <span class="mode-desc">Generates random applicants with Kenyan names, centers, statuses and collection locations.</span>
                    </span>
                </label>

                <label class="seeder-mode-option {{ old('mode') == 'both' ? 'selected' : '' }}">
                    <input type="radio" name="mode" value="both" {{ old('mode') == 'both' ? 'checked' : '' }}>
                    <span>
                        <span class="mode-title d-block">Both</span>
                        <span class="mode-desc">Seeds the curated set plus a random batch in a single operation.</span>
                    </span>
                </label>

                <div class="seeder-count {{ in_array(old('mode'), ['random', 'both']) ? 'show' : '' }}">
                    <label class="form-label">Random Batch Size (1–100)</label>
                    <input type="number" name="count" class="form-control" min="1" max="100" value="{{ old('count', 10) }}">
                    @error('count') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-play-fill me-2"></i>Execute Seed
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Recent Users -->
<div class="seeder-module mt-4">
    <div class="seeder-module-header">
        <h5><i class="bi bi-people me-2" style="color:var(--cyan)"></i>Recently Deployed Users</h5>
        <span class="seeder-id">SEC-LOG · AUDIT</span>
    </div>
    <div class="seeder-module-body p-0">
        <div class="table-responsive">
            <table class="table admin-table mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentUsers as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td><span class="mono">{{ $user->username }}</span></td>
                        <td>{{ $user->email }}</td>
                        <td><span class="badge-status {{ $user->role }}">{{ ucfirst($user->role) }}</span></td>
                        <td>{{ $user->created_at->format('d M Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No users yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.querySelectorAll('.seeder-mode-option input').forEach(function (radio) {
        radio.addEventListener('change', function () {
            document.querySelectorAll('.seeder-mode-option').forEach(function (opt) {
                opt.classList.remove('selected');
            });
            this.closest('.seeder-mode-option').classList.add('selected');
            var countBox = document.querySelector('.seeder-count');
            countBox.classList.toggle('show', this.value === 'random' || this.value === 'both');
        });
    });
</script>
@endsection
