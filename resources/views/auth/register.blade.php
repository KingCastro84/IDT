<x-guest-layout>
    @section('title', 'Register - IDReady')

    <div class="text-center mb-4">
        <i class="bi bi-person-plus fs-1 text-primary"></i>
        <h4 class="mt-2">Create Account</h4>
        <p class="text-muted small">Registration is currently disabled. Please contact the administrator.</p>
    </div>

    <a href="{{ route('login') }}" class="btn btn-cyan w-100">
        <i class="bi bi-box-arrow-in-right me-2"></i>Back to Login
    </a>
</x-guest-layout>
