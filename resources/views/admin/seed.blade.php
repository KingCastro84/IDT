@extends('admin.layouts.admin')
@section('title', 'Data Seeder - IDReady Admin')

@section('content')
<div class="seeder-hero">
    <div class="admin-page-heading">
        <h1 class="h3 mb-1">Data Seeder</h1>
        <span class="lead">Web-based seeding protocol — same modes as the interactive terminal</span>
    </div>
    <span class="seeder-status"><span class="status-dot live" style="width:6px;height:6px;"></span> SEED-PROTOCOL ACTIVE · v2.0</span>
</div>

<!-- Stats -->
<div class="seeder-stats">
    <div class="seeder-stat">
        <div class="val" data-count="{{ $stats['users'] }}">{{ $stats['users'] }}</div>
        <div class="lbl">Users</div>
    </div>
    <div class="seeder-stat">
        <div class="val" data-count="{{ $stats['applicants'] }}">{{ $stats['applicants'] }}</div>
        <div class="lbl">Applicants</div>
    </div>
    <div class="seeder-stat">
        <div class="val" style="color:var(--rose)" data-count="{{ $stats['superadmins'] }}">{{ $stats['superadmins'] }}</div>
        <div class="lbl">Superadmins</div>
    </div>
    <div class="seeder-stat">
        <div class="val" style="color:var(--amber)" data-count="{{ $stats['admins'] }}">{{ $stats['admins'] }}</div>
        <div class="lbl">Admins</div>
    </div>
    <div class="seeder-stat">
        <div class="val" style="color:var(--cyan)" data-count="{{ $stats['staff'] }}">{{ $stats['staff'] }}</div>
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
