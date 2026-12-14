@extends('layouts.app')

@section('title', 'Milestone')
@section('page-subtitle', 'Statistik Kontribusi')
@section('page-heading', 'Your Milestone')

@php
    // Progres menuju syarat sertifikat (maksimal 100%)
    $persenFood = min(100, $syaratFoodSaved > 0 ? ($foodSaved / $syaratFoodSaved) * 100 : 0);
    $persenPoin = min(100, $syaratPoin > 0 ? ($points / $syaratPoin) * 100 : 0);
@endphp

@push('styles')
    <style>
        /* ===== Kartu statistik: HP 1 kolom, layar lebar berjejer otomatis ===== */
        .ms-stats { display: grid; grid-template-columns: 1fr; gap: 16px; margin-bottom: 20px; }
        @media (min-width: 768px) {
            .ms-stats { grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); }
        }

        .ms-card { background: #eef2e2; border: 1px solid #dfe5c8; border-radius: 24px; padding: 20px 22px; box-shadow: 0 2px 6px rgba(0,0,0,.08); display: flex; flex-direction: column; gap: 14px; }
        .ms-card-head { display: flex; align-items: center; gap: 12px; }
        .ms-icon { width: 48px; height: 48px; flex-shrink: 0; border-radius: 50%; background: #556b16; display: flex; align-items: center; justify-content: center; box-shadow: 0 3px 8px rgba(0,0,0,.15); }
        .ms-label { font-size: 15px; font-weight: 800; color: #556b16; line-height: 1.2; }
        .ms-sub { font-size: 12px; color: #6b7a3a; }
        .ms-value { display: flex; align-items: baseline; gap: 8px; }
        .ms-value strong { font-size: clamp(40px, 9vw, 56px); font-weight: 800; color: #4f6a12; line-height: 1; letter-spacing: -1px; }
        .ms-value span { font-size: 18px; font-weight: 800; color: #8a9f2e; }

        /* Progres menuju sertifikat */
        .ms-progress { height: 10px; background: #dfe5c8; border-radius: 10px; overflow: hidden; }
        .ms-progress-bar { height: 100%; background: linear-gradient(90deg, #8a9f2e, #556b16); border-radius: 10px; }
        .ms-progress-text { font-size: 12px; color: #6b7a3a; }

        /* Tombol kuning, sama seperti tombol Beli */
        .btn-luweh { display: inline-flex; align-items: center; justify-content: center; gap: 8px; background: #ffd62e; color: #4f6a12; border: 0; border-radius: 30px; padding: 11px 26px; font-weight: 800; letter-spacing: .3px; text-decoration: none; cursor: pointer; box-shadow: 0 4px 10px rgba(0,0,0,.2); transition: transform .15s ease, box-shadow .15s ease; }
        .btn-luweh:hover { transform: translateY(-2px); box-shadow: 0 6px 14px rgba(0,0,0,.25); color: #4f6a12; }
        .btn-luweh:disabled { background: #ecebe2; color: #9a9f8a; box-shadow: none; transform: none; cursor: not-allowed; }

        /* UC06 alur a: belum ada kontribusi */
        .ms-empty { display: flex; gap: 12px; align-items: flex-start; background: #fff6d6; border: 1px solid #ffe08a; border-radius: 18px; padding: 14px 16px; margin-bottom: 20px; }
        .ms-empty strong { display: block; color: #556b16; font-size: 15px; font-weight: 800; }
        .ms-empty span { color: #6b7a3a; font-size: 13px; line-height: 1.5; }

        /* Panel sertifikat */
        .panel { background: #fff; border: 1px solid #dfe5c8; border-radius: 24px; padding: 20px 22px; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
        .panel-title { font-size: 16px; font-weight: 800; color: #556b16; margin-bottom: 4px; }
        .panel-desc { font-size: 13px; color: #6b7a3a; margin-bottom: 16px; }
        .ms-cert-form { display: flex; flex-direction: column; gap: 12px; }
        @media (min-width: 768px) {
            .ms-cert-form { flex-direction: row; align-items: flex-end; }
            .ms-cert-field { flex: 1; }
        }
        .ms-cert-field label { display: block; font-size: 13px; font-weight: 700; color: #556b16; margin-bottom: 6px; }
        .ms-cert-input { width: 100%; padding: 11px 16px; border: 1.5px solid #c9d49a; border-radius: 14px; font-size: 14px; color: #4f6a12; }
        .ms-cert-input:focus { outline: none; border-color: #8a9f2e; box-shadow: 0 0 0 3px rgba(138,159,46,.25); }
        .ms-cert-input:disabled { background: #f5f5f0; color: #9a9f8a; }
        .ms-cert-note { display: flex; gap: 8px; align-items: flex-start; font-size: 12.5px; color: #6b7a3a; background: #f4f7e8; border-radius: 12px; padding: 10px 12px; margin-top: 14px; }
        .ms-error { font-size: 12px; color: #b3261e; margin-top: 6px; }
    </style>
@endpush

@section('content')
    {{-- UC06 alur a: belum ada kontribusi --}}
    @if ($belumAdaKontribusi)
        <div class="ms-empty">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="#b07800" aria-hidden="true" style="flex-shrink:0;margin-top:1px;">
                <path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
            </svg>
            <div>
                <strong>Belum ada kontribusi</strong>
                <span>
                    {{ $isCourier
                        ? 'Antarkan pesanan sebagai Food Hero untuk mulai mengumpulkan poin dan menyelamatkan makanan.'
                        : 'Pesan makanan surplus untuk mulai menyelamatkan makanan.' }}
                </span>
            </div>
        </div>
    @endif

    {{-- UC14 (kurir): Card jumlah poin yang dimiliki + tombol Redeem Points (di atas Total Food Saved) --}}
    @if ($isCourier)
        <div class="ms-card mb-3">
            <div class="ms-card-head justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <span class="ms-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="#ffd62e" aria-hidden="true">
                            <path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1L12 2z"/>
                        </svg>
                    </span>
                    <div>
                        <div class="ms-label">Your Points</div>
                        <div class="ms-sub">Tukarkan poinmu dengan makanan dari resto mitra LUWEH</div>
                    </div>
                </div>

                <a href="{{ route('courier.redeem') }}" class="btn-luweh">Redeem Points</a>
            </div>

            <div class="ms-value">
                <strong>{{ fmod((float) $points, 1) == 0 ? number_format($points, 0, ',', '.') : number_format($points, 1, ',', '.') }}</strong>
                <span>Points</span>
            </div>
        </div>
    @endif

    <div class="ms-stats">
        {{-- UC06: Total Food Saved (pelanggan & kurir) --}}
        <div class="ms-card">
            <div class="ms-card-head">
                <span class="ms-icon">
                    {{-- Ikon daun (solid) --}}
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="#ffd62e" aria-hidden="true">
                        <path d="M21 3c-9 0-15 4-15 11 0 1.6.4 3 1.1 4.2L4 21.3 5.4 22.7l3.1-3.1C9.7 20.5 11.2 21 13 21c6.5 0 8-7.5 8-18zM8.9 18.1C8.3 17.1 8 16 8 14.8 13 13 15.5 9.6 17 6c-1 4.6-3.6 9.4-8.1 12.1z"/>
                    </svg>
                </span>
                <div>
                    <div class="ms-label">Total Food Saved</div>
                    <div class="ms-sub">Dari pesanan yang sudah selesai</div>
                </div>
            </div>

            <div class="ms-value">
                <strong>{{ number_format($foodSaved, 1, ',', '.') }}</strong>
                <span>Kg</span>
            </div>

            <div>
                <div class="ms-progress" role="progressbar" aria-valuenow="{{ round($persenFood) }}" aria-valuemin="0" aria-valuemax="100">
                    <div class="ms-progress-bar" style="width: {{ $persenFood }}%;"></div>
                </div>
                <div class="ms-progress-text mt-1">
                    {{ number_format($foodSaved, 1, ',', '.') }} / {{ $syaratFoodSaved }} kg untuk sertifikat
                </div>
            </div>
        </div>

        {{-- UC06: Total Points (khusus kurir; pelanggan tidak mendapat poin) --}}
        @if ($isCourier)
            <div class="ms-card">
                <div class="ms-card-head">
                    <span class="ms-icon">
                        {{-- Ikon bintang (solid) --}}
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="#ffd62e" aria-hidden="true">
                            <path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1L12 2z"/>
                        </svg>
                    </span>
                    <div>
                        <div class="ms-label">Total Points</div>
                        <div class="ms-sub">Diperoleh dari setiap pengantaran pesanan</div>
                    </div>
                </div>

                <div class="ms-value">
                    <strong>{{ fmod((float) $points, 1) == 0 ? number_format($points, 0, ',', '.') : number_format($points, 1, ',', '.') }}</strong>
                    <span>Points</span>
                </div>

                <div>
                    <div class="ms-progress" role="progressbar" aria-valuenow="{{ round($persenPoin) }}" aria-valuemin="0" aria-valuemax="100">
                        <div class="ms-progress-bar" style="width: {{ $persenPoin }}%;"></div>
                    </div>
                    <div class="ms-progress-text mt-1">{{ fmod((float) $points, 1) == 0 ? number_format($points, 0, ',', '.') : number_format($points, 1, ',', '.') }} / {{ $syaratPoin }} poin untuk sertifikat</div>
                </div>
            </div>
        @endif
    </div>

    {{-- UC07: penerbitan & unduh sertifikat --}}
    <div class="panel">
        <div class="panel-title">Sertifikat Eco Contributor</div>
        <div class="panel-desc">
            @if ($isCourier)
                Terbuka setelah menyelamatkan {{ $syaratFoodSaved }} kg makanan atau mengumpulkan {{ $syaratPoin }} poin.
            @else
                Terbuka setelah menyelamatkan {{ $syaratFoodSaved }} kg makanan.
            @endif
        </div>

        <form action="{{ route('milestone.download') }}" method="POST" class="ms-cert-form">
            @csrf
            <div class="ms-cert-field">
                <label for="nama_penerima">Nama Penerima Sertifikat</label>
                <input type="text"
                       id="nama_penerima"
                       name="nama_penerima"
                       class="ms-cert-input"
                       placeholder="Masukkan nama penerima"
                       value="{{ old('nama_penerima', auth()->user()->name) }}"
                       maxlength="255"
                       required
                       @disabled(!$eligible)>
                @error('nama_penerima')
                    <div class="ms-error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn-luweh" @disabled(!$eligible)>
                {{-- Ikon unduh (solid) --}}
                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M11 3h2v9.2l3.3-3.3 1.4 1.4L12 16l-5.7-5.7 1.4-1.4 3.3 3.3V3zM4 18h16v3H4v-3z"/>
                </svg>
                Download Certificate
            </button>
        </form>

        {{-- UC07 alur a: syarat sertifikat belum tercapai --}}
        @unless ($eligible)
            <div class="ms-cert-note">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="#8a9f2e" aria-hidden="true" style="flex-shrink:0;margin-top:1px;">
                    <path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/>
                </svg>
                <span>Sertifikat digital belum tersedia. Terus selamatkan makanan untuk membukanya.</span>
            </div>
        @endunless
    </div>
@endsection
