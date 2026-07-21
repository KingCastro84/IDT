<x-guest-layout>
    @section('title', 'Forgot Password - IDReady')

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-4 text-muted small">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link.') }}
    </div>

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" class="form-control form-control-lg" type="email" name="email" :value="old('email')" required autofocus placeholder="your@email.com">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div class="d-flex justify-content-between align-items-center">
            <a href="{{ route('login') }}" class="text-muted small text-decoration-none">
                <i class="bi bi-arrow-left me-1"></i>Back to Login
            </a>
            <button type="submit" class="btn btn-cyan">
                <i class="bi bi-envelope me-2"></i>{{ __('Email Reset Link') }}
            </button>
        </div>
    </form>
</x-guest-layout>
