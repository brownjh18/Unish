<x-guest-layout>
    <div class="text-center mb-4">
        <h2 class="h4 text-gray-900 mb-2">Confirm Password</h2>
        <p class="text-muted">Please confirm your password</p>
    </div>

    <div class="mb-4">
        <p class="text-muted">{{ __('This is a secure area of the application. Please confirm your password before continuing.') }}</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="user">
        @csrf

        <div class="form-group mb-3">
            <input id="password" type="password" class="form-control form-control-user @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="Password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <button type="submit" class="btn btn-primary btn-user btn-block w-100">
                Confirm
            </button>
        </div>
    </form>
</x-guest-layout>
