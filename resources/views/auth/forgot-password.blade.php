<x-guest-layout>
    <div class="text-center mb-4">
        <h2 class="h4 text-gray-900 mb-2">Forgot Password</h2>
        <p class="text-muted">Enter your email to reset your password</p>
    </div>

    @if (session('status'))
        <div class="alert alert-success" role="alert">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="user">
        @csrf

        <div class="form-group mb-3">
            <input id="email" type="email" class="form-control form-control-user @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autofocus placeholder="Email Address">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <button type="submit" class="btn btn-primary btn-user btn-block w-100">
                Reset Password
            </button>
        </div>
    </form>
</x-guest-layout>
