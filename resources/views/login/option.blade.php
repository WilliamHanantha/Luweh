<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - LUWEH</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="auth-screen">

    {{-- Decorative Background --}}
    <x-auth-bg />

    <div class="auth-container">
        {{-- Brand Logo Center --}}
        <div class="option-brand-area">
            <x-luweh-logo size="lg" />
        </div>

        {{-- Action Buttons --}}
        <div class="option-actions">
            <a href="{{ route('login') }}" class="btn-auth-white">
                Login
            </a>

            <a href="{{ route('signup.role') }}" class="btn-auth-yellow">
                Sign Up
            </a>
        </div>
    </div>

</body>

</html>
