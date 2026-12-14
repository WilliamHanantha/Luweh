@extends('layouts.app')

@section('title', 'Profile')

@section('back-url', $homeUrl)

@section('page-subtitle', ucfirst($user->role))

@section('page-heading', 'Profile')

@push('styles')
    <style>
        .profile-wrapper {
            max-width: 520px;
            margin: 0 auto;
            padding-bottom: 36px;
        }

        .profile-card {
            background: #eef2e2;
            border: 1px solid #dfe5c8;
            border-radius: 24px;
            padding: 20px 22px;
            margin-bottom: 18px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, .06);
        }

        .profile-card-title {
            font-size: 16px;
            font-weight: 800;
            color: #4f6a12;
            margin-bottom: 14px;
        }

        .profile-input {
            width: 100%;
            background: #ffffff;
            border: 1.5px solid #d4dec0;
            border-radius: 12px;
            padding: 11px 14px;
            font-size: 14px;
            font-weight: 600;
            color: #384b0c;
            outline: none;
        }

        .profile-input:focus {
            border-color: #7d9b23;
            box-shadow: 0 0 0 3px rgba(125, 155, 35, 0.14);
        }

        .btn-profile-save {
            background: #fabc22;
            color: #384b0c;
            border: 0;
            border-radius: 999px;
            padding: 10px 26px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 3px 10px rgba(250, 188, 34, 0.35);
            transition: transform .15s ease, background-color .15s ease;
        }

        .btn-profile-save:hover {
            background: #f0b115;
            transform: translateY(-1px);
        }

        .profile-logout-wrap {
            margin-top: 28px;
            padding-top: 16px;
            border-top: 1px solid #e6eadc;
            display: flex;
            justify-content: center;
        }

        .profile-logout-btn {
            color: #e04848;
        }

        .profile-logout-btn:hover {
            background-color: rgba(224, 72, 72, 0.1);
            color: #c93333;
        }

        .profile-rating-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .profile-rating-score {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 28px;
            font-weight: 800;
            color: #4f6a12;
            line-height: 1;
        }

        .profile-rating-stars {
            display: inline-flex;
            gap: 3px;
            font-size: 18px;
            color: #d4dec0;
        }

        .profile-rating-stars .filled {
            color: #fabc22;
        }

        .profile-rating-meta {
            font-size: 13px;
            font-weight: 600;
            color: #6b7d3b;
            margin-top: 4px;
        }
    </style>
@endpush

@section('content')
    <div class="profile-wrapper">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show custom-alert" role="alert">
                <span>{{ session('success') }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (isset($errors) && $errors->any())
            <div class="auth-error-box" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($isFnbOwner)
            @php
                $ratingValue = round((float) ($user->rating ?? 0), 1);
                $filledStars = (int) round($ratingValue);
            @endphp
            <div class="profile-card">
                <div class="profile-card-title mb-2">Rating Restoran</div>
                <div class="profile-rating-card">
                    <div>
                        <div class="fw-bold" style="color: #384b0c; font-size: 15px;">
                            {{ $user->nama_resto ?? ($user->username ?? $user->name) }}
                        </div>
                        <div class="profile-rating-stars mt-1" aria-label="Rating {{ number_format($ratingValue, 1) }} dari 5">
                            @for ($i = 1; $i <= 5; $i++)
                                <span class="{{ $i <= $filledStars ? 'filled' : '' }}">&#9733;</span>
                            @endfor
                        </div>
                        <div class="profile-rating-meta">
                            {{ $totalUlasan > 0 ? "Dari {$totalUlasan} ulasan pelanggan" : 'Belum ada ulasan pelanggan' }}
                        </div>
                    </div>

                    <div class="profile-rating-score">
                        <span>{{ number_format($ratingValue, 1) }}</span>
                        <span style="color: #fabc22; font-size: 24px;">&#9733;</span>
                    </div>
                </div>
            </div>
        @endif

        {{-- Card 1: Edit Profile (Nama saja) --}}
        <div class="profile-card">
            <div class="profile-card-title">Edit Profile</div>

            <form action="{{ route('profile.update-name') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="auth-field-label" for="username">Nama</label>
                    <input type="text"
                           id="username"
                           name="username"
                           class="profile-input"
                           value="{{ old('username', $user->username ?? $user->name) }}"
                           placeholder="Masukkan nama"
                           maxlength="50"
                           required>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn-profile-save">Simpan Nama</button>
                </div>
            </form>
        </div>

        {{-- Card 2: Edit Alamat (Maps + Detail Lokasi, khusus Customer & FnB Owner) --}}
        @if (!$isCourier)
            <div class="profile-card">
                <div class="profile-card-title">{{ $isFnbOwner ? 'Edit Alamat Restoran' : 'Edit Alamat' }}</div>

                <form action="{{ route('profile.update-address') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <x-map-picker
                        :label="$isFnbOwner ? 'Pin Lokasi Restoran di Map' : 'Pin Lokasi di Map'"
                        :lat="$user->latitude ?? -7.2575"
                        :lng="$user->longitude ?? 112.7521" />

                    <div class="mb-3">
                        <label class="auth-field-label" for="detail_lokasi">Detail Lokasi</label>
                        <input type="text"
                               id="detail_lokasi"
                               name="detail_lokasi"
                               class="profile-input"
                               value="{{ old('detail_lokasi', $alamatDetail ?? '') }}"
                               placeholder="Masukkan detail alamat"
                               maxlength="100"
                               required>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn-profile-save">Simpan Alamat</button>
                    </div>
                </form>
            </div>
        @endif

        {{-- Tombol Logout di bagian bawah (style sama seperti sidebar, text button merah dengan ikon tanpa stroke) --}}
        <div class="profile-logout-wrap">
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="luweh-logout-btn profile-logout-btn">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </div>
@endsection
