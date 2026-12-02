<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LUWEH</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="auth-page-white">

    {{-- Top Green Header --}}
    <div class="auth-top-hero">
        <x-auth-bg />
        <div class="auth-top-hero-inner">
            <header class="role-header">
                <a href="{{ route('option') }}" class="auth-back-btn" aria-label="Kembali">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="15 18 9 12 15 6"></polyline>
                    </svg>
                </a>

                <x-luweh-logo size="sm" />
            </header>
        </div>
    </div>

    {{-- Full-Width White Form Sheet --}}
    <main class="auth-sheet-full">
        <form action="{{ route('login.post') }}" method="POST" class="auth-sheet-inner">
            @csrf
            @if (!empty($selectedRole ?? old('expected_role')))
                <input type="hidden" name="expected_role" value="{{ $selectedRole ?? old('expected_role') }}">
            @endif

            <div>
                <h1 class="auth-hello-title">
                    Hello, <span>Saviours!</span>
                </h1>

                @if (isset($errors) && $errors->any())
                    <div class="auth-error-box" role="alert">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Email --}}
                <div class="auth-field-group">
                    <label class="auth-field-label" for="email">Email</label>
                    <input type="email"
                           id="email"
                           name="email"
                           class="auth-input"
                           placeholder="Email Address"
                           value="{{ old('email') }}"
                           required
                           autocomplete="email">
                </div>

                {{-- Password --}}
                <div class="auth-field-group">
                    <label class="auth-field-label" for="password">Password</label>
                    <input type="password"
                           id="password"
                           name="password"
                           class="auth-input"
                           placeholder="Password"
                           required
                           autocomplete="current-password">
                </div>

                {{-- Remember Me & Forgot Password --}}
                <div class="auth-meta-row">
                    <label class="auth-remember-label" for="remember">
                        <input type="checkbox"
                               id="remember"
                               name="remember"
                               class="auth-remember-checkbox"
                               {{ old('remember') ? 'checked' : '' }}>
                        <span>Remember Me</span>
                    </label>

                    <a href="#" class="auth-forgot-link" onclick="event.preventDefault();">Forgot Password?</a>
                </div>
            </div>

            {{-- Submit & Switch Link --}}
            <div class="auth-submit-wrap">
                <button type="submit" class="btn-auth-yellow">
                    Login
                </button>

                <p class="auth-switch-text">
                    Don't have an account? <a href="{{ route('signup.role') }}">Sign Up</a>
                </p>
            </div>
        </form>
    </main>

</body>

</html>
