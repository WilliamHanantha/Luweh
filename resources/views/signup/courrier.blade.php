<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up Courier - LUWEH</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="auth-page-white">

    {{-- Top Green Header --}}
    <div class="auth-top-hero">
        <x-auth-bg />
        <div class="auth-top-hero-inner">
            <header class="role-header">
                <a href="{{ route('signup.role') }}" class="auth-back-btn" aria-label="Kembali">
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
        <form action="{{ route('signup.courrier.post') }}" method="POST" class="auth-sheet-inner">
            @csrf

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

                {{-- Name / Username --}}
                <div class="auth-field-group">
                    <label class="auth-field-label" for="username">Name</label>
                    <input type="text"
                           id="username"
                           name="username"
                           class="auth-input"
                           placeholder="Fullname"
                           value="{{ old('username') }}"
                           required>
                </div>

                {{-- Email --}}
                <div class="auth-field-group">
                    <label class="auth-field-label" for="email">Email</label>
                    <input type="email"
                           id="email"
                           name="email"
                           class="auth-input"
                           placeholder="Email Address"
                           value="{{ old('email') }}"
                           required>
                </div>

                {{-- Telephone Number --}}
                <div class="auth-field-group">
                    <label class="auth-field-label" for="no_telepon">Telephone Number</label>
                    <input type="text"
                           id="no_telepon"
                           name="no_telepon"
                           class="auth-input"
                           placeholder="Telephone Number"
                           value="{{ old('no_telepon') }}">
                </div>

                {{-- Vehicle Type --}}
                <div class="auth-field-group">
                    <label class="auth-field-label" for="vehicle_type">Vehicle Type</label>
                    <select id="vehicle_type"
                            name="vehicle_type"
                            class="auth-input"
                            required>
                        <option value="" disabled {{ old('vehicle_type') ? '' : 'selected' }} hidden>Vehicle Type</option>
                        <option value="Motor" {{ old('vehicle_type') === 'Motor' ? 'selected' : '' }}>Motor</option>
                        <option value="Mobil" {{ old('vehicle_type') === 'Mobil' ? 'selected' : '' }}>Mobil</option>
                    </select>
                </div>

                {{-- Password --}}
                <div class="auth-field-group">
                    <label class="auth-field-label" for="password">Password</label>
                    <input type="password"
                           id="password"
                           name="password"
                           class="auth-input"
                           placeholder="Password"
                           required>
                </div>

                {{-- Confirm Password --}}
                <div class="auth-field-group">
                    <label class="auth-field-label" for="password_confirmation">Confirm Password</label>
                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           class="auth-input"
                           placeholder="Confirm Password"
                           required>
                </div>
            </div>

            {{-- Submit & Switch Link --}}
            <div class="auth-submit-wrap">
                <button type="submit" class="btn-auth-yellow">
                    Sign Up
                </button>

                <p class="auth-switch-text">
                    Already an account? <a href="{{ route('login') }}">Sign In</a>
                </p>
            </div>
        </form>
    </main>

</body>

</html>
