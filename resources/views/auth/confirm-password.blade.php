<x-guest-layout>
    @section('title', 'Confirm Password - IDReady')

    <div class="mb-4 text-muted small">
        {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input id="password" class="form-control form-control-lg" type="password" name="password" required autocomplete="current-password" placeholder="Enter your password">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-cyan btn-lg">
                <i class="bi bi-shield-check me-2"></i>{{ __('Confirm') }}
            </button>
        </div>
    </form>
</x-guest-layout>
