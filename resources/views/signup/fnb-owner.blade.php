<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up FnB Owner - LUWEH</title>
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
        <form action="{{ route('signup.fnb-owner.post') }}" method="POST" class="auth-sheet-inner">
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

                {{-- FnB Name --}}
                <div class="auth-field-group">
                    <label class="auth-field-label" for="nama_resto">FnB Name</label>
                    <input type="text"
                           id="nama_resto"
                           name="nama_resto"
                           class="auth-input"
                           placeholder="FnB Name"
                           value="{{ old('nama_resto') }}"
                           required>
                </div>

                {{-- Location Detail --}}
                <div class="auth-field-group">
                    <label class="auth-field-label" for="alamat_resto">Location Detail</label>
                    <input type="text"
                           id="alamat_resto"
                           name="alamat_resto"
                           class="auth-input"
                           placeholder="Location Detail"
                           value="{{ old('alamat_resto') }}"
                           required>
                </div>

                {{-- Map Location Picker --}}
                <x-map-picker label="Pin FnB Location on Map" />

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

                {{-- Persetujuan Tukar Poin Courier --}}
                <div class="auth-field-group mt-3">
                    <label class="d-flex align-items-start gap-2" style="font-size: 12.5px; color: #4d6812; font-weight: 600; cursor: pointer;">
                        <input type="checkbox"
                               name="setuju_tukar_point"
                               value="1"
                               class="auth-remember-checkbox mt-1 flex-shrink-0"
                               {{ old('setuju_tukar_point') ? 'checked' : '' }}
                               required>
                        <span>Saya menyetujui bahwa seluruh makanan dari resto ini dapat ditukarkan dengan poin milik Volunteer Courier.</span>
                    </label>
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
