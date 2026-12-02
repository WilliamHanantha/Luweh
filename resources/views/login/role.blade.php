<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $mode === 'signup' ? 'Sign Up As' : 'Log in as' }} - LUWEH</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="auth-page-white">

    {{-- Top Green Header --}}
    <div class="auth-top-hero">
        <x-auth-bg />
        <div class="auth-top-hero-inner">
            <header class="role-header">
                <a href="{{ route('option') }}" class="auth-back-btn" aria-label="Kembali">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="15 18 9 12 15 6"></polyline>
                    </svg>
                </a>

                <x-luweh-logo size="sm" />
            </header>
        </div>
    </div>

    {{-- Full-Width White Bottom Sheet --}}
    <main class="auth-sheet-full">
        <div class="auth-sheet-inner">
            <div>
                <h1 class="role-title">
                    {{ $mode === 'signup' ? 'Sign Up As' : 'Log in as' }}
                </h1>

                <div class="role-list" id="roleList">
                    <button type="button" class="role-option-btn" data-role="customer"
                        data-url="{{ $mode === 'signup' ? route('signup.customer') : route('login', ['role' => 'customer']) }}">
                        Customer
                    </button>

                    <button type="button" class="role-option-btn" data-role="fnb"
                        data-url="{{ $mode === 'signup' ? route('signup.fnb-owner') : route('login', ['role' => 'fnb-owner']) }}">
                        FnB Business
                    </button>

                    <button type="button" class="role-option-btn" data-role="courier"
                        data-url="{{ $mode === 'signup' ? route('signup.courrier') : route('login', ['role' => 'courrier']) }}">
                        Volunteer Courier
                    </button>
                </div>
            </div>

            <div class="role-next-wrap">
                <button type="button" class="btn-auth-yellow" id="btnNext" disabled>
                    Next
                </button>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const roleButtons = document.querySelectorAll('.role-option-btn');
            const btnNext = document.getElementById('btnNext');
            let targetUrl = null;

            roleButtons.forEach(function(btn) {
                btn.addEventListener('click', function() {
                    roleButtons.forEach(b => b.classList.remove('selected'));
                    btn.classList.add('selected');
                    targetUrl = btn.getAttribute('data-url');
                    btnNext.disabled = false;
                });
            });

            btnNext.addEventListener('click', function() {
                if (targetUrl) {
                    window.location.href = targetUrl;
                }
            });
        });
    </script>

</body>

</html>
