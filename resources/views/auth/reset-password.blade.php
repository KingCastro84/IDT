<x-guest-layout>
    @section('title', 'Reset Password - IDReady')

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" class="form-control form-control-lg" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" placeholder="your@email.com">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">New Password</label>
            <input id="password" class="form-control form-control-lg" type="password" name="password" required autocomplete="new-password" placeholder="New password">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Confirm New Password</label>
            <input id="password_confirmation" class="form-control form-control-lg" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Confirm new password">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
        </div>

        <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-cyan btn-lg">
                <i class="bi bi-check-lg me-2"></i>{{ __('Reset Password') }}
            </button>
        </div>
    </form>
</x-guest-layout>
