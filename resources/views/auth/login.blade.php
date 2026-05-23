<x-guest-layout>

    <div class="auth-form-header">

        <h2>Welcome Back</h2>

        <p>
            Login to Kyrentz Travel Admin Panel
        </p>

    </div>

    <x-auth-session-status
        class="auth-success"
        :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">

        @csrf

        <!-- EMAIL -->
        <div class="auth-group">

            <label>Email Address</label>

            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                placeholder="Enter your email">

            <x-input-error
                :messages="$errors->get('email')"
                class="auth-error" />

        </div>

        <!-- PASSWORD -->
        <div class="auth-group">

            <label>Password</label>

            <input
                type="password"
                name="password"
                required
                placeholder="Enter your password">

            <x-input-error
                :messages="$errors->get('password')"
                class="auth-error" />

        </div>

        <!-- REMEMBER -->
        <div class="remember-row">

            <label class="remember-check">

                <input type="checkbox" name="remember">

                <span>Remember me</span>

            </label>

            @if (Route::has('password.request'))

                <a href="{{ route('password.request') }}"
                    class="forgot-link">

                    Forgot Password?

                </a>

            @endif

        </div>

        <!-- BUTTON -->
        <button type="submit" class="auth-btn">

            Sign In

        </button>

    </form>

</x-guest-layout>