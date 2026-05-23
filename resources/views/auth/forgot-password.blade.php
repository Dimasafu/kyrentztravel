<x-guest-layout>

    <div class="auth-form-header">

        <h2>Forgot Password</h2>

        <p>
            Enter your email and we’ll send
            a reset link to your inbox.
        </p>

    </div>

    <x-auth-session-status
        class="auth-success"
        :status="session('status')" />

    <form method="POST"
        action="{{ route('password.email') }}">

        @csrf

        <div class="auth-group">

            <label>Email Address</label>

            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                placeholder="Enter your email">

            <x-input-error
                :messages="$errors->get('email')"
                class="auth-error" />

        </div>

        <button type="submit" class="auth-btn">

            Send Reset Link

        </button>

        <div class="back-login">

            <a href="{{ route('login') }}">

                Back to Login

            </a>

        </div>

    </form>

</x-guest-layout>