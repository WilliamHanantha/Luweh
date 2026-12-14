<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in as - LUWEH</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="auth-page-white">

    {{-- Top Green Header --}}
    <div class="auth-top-hero">
        <x-auth-bg />
        <div class="auth-top-hero-inner">
            <header class="role-header">
                <a href="{{ route('login') }}" class="auth-back-btn" aria-label="Kembali">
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
        <form action="{{ route('login.select-role.post') }}" method="POST" class="auth-sheet-inner">
            @csrf
            <input type="hidden" name="user_id" id="selectedUserId" value="">

            <div>
                <h1 class="role-title mb-2">Log in as</h1>
                <p class="text-center text-muted mb-4" style="font-size: 13px;">
                    Email <strong>{{ $email }}</strong> memiliki beberapa role. Pilih akun untuk masuk.
                </p>

                @if (isset($errors) && $errors->any())
                    <div class="auth-error-box" role="alert">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="role-list" id="roleList">
                    @foreach ($accounts as $account)
                        @php
                            $roleLabel = match ($account->role) {
                                'fnb-owner'           => 'FnB Business',
                                'courrier', 'courier' => 'Volunteer Courier',
                                default               => 'Customer',
                            };
                        @endphp
                        <button type="button"
                                class="role-option-btn"
                                data-user-id="{{ $account->id }}">
                            <div>{{ $roleLabel }}</div>
                            @if ($account->username)
                                <small style="font-size: 12px; font-weight: 500; opacity: 0.78;">
                                    {{ '@' . $account->username }}
                                </small>
                            @endif
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="role-next-wrap">
                <button type="submit" class="btn-auth-yellow" id="btnNext" disabled>
                    Next
                </button>
            </div>
        </form>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const roleButtons = document.querySelectorAll('.role-option-btn');
            const selectedUserId = document.getElementById('selectedUserId');
            const btnNext = document.getElementById('btnNext');

            roleButtons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    roleButtons.forEach(b => b.classList.remove('selected'));
                    btn.classList.add('selected');
                    selectedUserId.value = btn.getAttribute('data-user-id');
                    btnNext.disabled = false;
                });
            });
        });
    </script>

</body>

</html>
