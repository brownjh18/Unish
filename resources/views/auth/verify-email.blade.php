<x-guest-layout>
    <div class="text-center mb-4">
        <h2 class="h4 text-gray-900 mb-2">Email Verification</h2>
        <p class="text-muted">Please verify your email address</p>
    </div>

    <div class="mb-4">
        <p class="text-muted">{{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}</p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success" role="alert">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="d-flex justify-content-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-primary">
                Resend Verification Email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-link">
                Log Out
            </button>
        </form>
    </div>
</x-guest-layout>
