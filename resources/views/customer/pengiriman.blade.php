@extends('layouts.app')

@section('title', 'Your Order')
@section('page-heading', 'Your Order')
@section('back-url', url('/customer-home'))

@push('styles')
    <style>
        .peng-wrap {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 16px 12px 32px;
            color: #556b16;
        }

        .peng-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 0 28px;
            align-items: start;
        }

        .peng-col {
            min-width: 0;
        }

        .peng-panel {
            background: #fff;
            border: 1px solid #dfe5c8;
            border-radius: 24px;
            padding: 18px 20px;
            margin-bottom: 16px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .08);
        }

        .peng-title {
            font-size: 15px;
            font-weight: 800;
            color: #556b16;
            margin-bottom: 12px;
        }

        .peng-order-no {
            font-size: 13px;
            color: #8a9f2e;
            font-weight: 700;
            margin-bottom: 2px;
        }

        .peng-status {
            font-size: 26px;
            font-weight: 800;
            color: #4f6a12;
            margin: 0 0 4px;
        }

        .peng-method {
            font-size: 14px;
            font-weight: 700;
            color: #6b7a3a;
            margin-bottom: 12px;
        }

        .peng-eta {
            background: #f4f7e8;
            border-radius: 16px;
            padding: 12px 14px;
        }

        .peng-eta small {
            font-size: 12px;
            color: #6b7a3a;
        }

        .peng-eta-value {
            font-size: 22px;
            font-weight: 800;
            color: #4f6a12;
            line-height: 1.2;
            margin: 0;
        }

        .peng-step {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 14px;
        }

        .peng-step:last-child {
            margin-bottom: 0;
        }

        .peng-dot {
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 14px;
            background: #e9eddc;
            color: #8a9f2e;
        }

        .peng-dot.done {
            background: #556b16;
            color: #fff;
        }

        .peng-step-label {
            font-size: 15px;
            color: #999;
        }

        .peng-step-label.done {
            color: #556b16;
        }

        .peng-step-label.now {
            font-weight: 800;
            color: #4f6a12;
        }

        .peng-badge {
            margin-left: auto;
            background: #ffd62e;
            color: #4f6a12;
            font-size: 11px;
            font-weight: 800;
            border-radius: 20px;
            padding: 3px 12px;
        }

        .peng-text {
            font-size: 15px;
            font-weight: 700;
            color: #4f6a12;
            margin: 0;
            line-height: 1.4;
            word-break: break-word;
        }

        .peng-muted {
            font-size: 14px;
            color: #6b7a3a;
            margin: 0;
        }

        .peng-item {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px dashed #dfe5c8;
            font-size: 15px;
            color: #4f6a12;
            font-weight: 700;
        }

        .peng-item:last-of-type {
            border-bottom: 0;
        }

        .peng-total {
            display: flex;
            justify-content: space-between;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1.5px dashed #c9d49a;
            font-size: 18px;
            font-weight: 800;
            color: #4f6a12;
        }

        .peng-warn {
            background: #fff6d6;
            border: 1px solid #ffe08a;
            border-radius: 16px;
            padding: 12px 14px;
            color: #8a5a00;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .peng-warn strong {
            display: block;
            margin-bottom: 4px;
            font-weight: 800;
        }

        .peng-btn-wrap {
            margin-top: 4px;
        }

        .peng-btn {
            display: block;
            width: 100%;
            text-align: center;
            text-decoration: none;
            background: #ffd62e;
            color: #4f6a12;
            border: 0;
            border-radius: 30px;
            padding: 14px 0;
            font-size: 16px;
            font-weight: 800;
            letter-spacing: .5px;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0, 0, 0, .2);
            transition: transform .15s ease, box-shadow .15s ease;
        }

        .peng-btn:hover {
            color: #4f6a12;
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(0, 0, 0, .25);
        }

        .peng-btn.small {
            display: inline-block;
            width: auto;
            padding: 8px 24px;
            font-size: 14px;
        }

        /* Penilaian pesanan */
        .ulasan-panel {
            border: 2px solid #ffd62e;
        }

        .ulasan-ok {
            background: #f4f7e8;
            color: #4f6a12;
            border-radius: 16px;
            padding: 10px 14px;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .ulasan-stars {
            position: relative;
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
            gap: 6px;
        }

        .ulasan-stars input {
            position: absolute;
            opacity: 0;
            width: 1px;
            height: 1px;
            pointer-events: none;
        }

        .ulasan-stars label {
            font-size: 40px;
            line-height: 1;
            color: #dfe5c8;
            cursor: pointer;
            transition: color .15s ease, transform .15s ease;
        }

        .ulasan-stars label:hover {
            transform: scale(1.1);
        }

        .ulasan-stars label:hover,
        .ulasan-stars label:hover~label,
        .ulasan-stars input:checked~label {
            color: #f5c400;
        }

        .ulasan-stars input:focus-visible+label {
            outline: 2px solid #556b16;
            border-radius: 6px;
        }

        .ulasan-static {
            display: flex;
            gap: 4px;
            font-size: 28px;
            line-height: 1;
            color: #dfe5c8;
        }

        .ulasan-static .on {
            color: #f5c400;
        }

        /* Tablet dan desktop: dua kolom, mengisi lebar layar */
        @media (min-width: 992px) {
            .peng-wrap {
                padding: 24px 40px 40px;
            }

            .peng-grid {
                grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            }

            .peng-panel {
                padding: 22px 28px;
            }

            .peng-status {
                font-size: 30px;
            }

            .peng-btn-wrap {
                max-width: none;
                margin: 8px 0 0;
            }
        }
    </style>
@endpush

@section('content')

<div class="container py-3" style="max-width: 850px; color: #556b16;">

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-4 mb-3" role="alert">
            <span>{{ session('error') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 p-4 mb-3">
        <p class="text-muted mb-1">
            Order #{{ $pesanan->id }}
        </p>

        <h3 class="fw-bold">{{ $statusLabel }}</h3>


        @if (in_array($pesanan->status, ['canceled', 'cancelled']))
            @php
                $isAutoExpired = $pesanan->status === 'cancelled'
                    || (
                        $pesanan->metode_pengiriman === 'Delivery'
                        && $pesanan->courier_user_id === null
                        && $pesanan->created_at
                        && $pesanan->updated_at
                        && $pesanan->created_at->diffInMinutes($pesanan->updated_at) >= \App\Models\Pesanan::EXPIRE_MINUTES
                    );
            @endphp
            <div class="alert alert-warning mt-3">
                <strong>Pesanan Dibatalkan</strong>
                <p class="mb-2">
                    @if ($isAutoExpired)
                        Mohon maaf, kurir tidak ditemukan dalam waktu
                        {{ \App\Models\Pesanan::EXPIRE_MINUTES }} menit sehingga pesanan dibatalkan dan stok makanan telah dikembalikan.
                    @else
                        Pesanan ini telah Anda batalkan dan stok makanan telah dikembalikan.
                    @endif
                </p>

                <a href="{{ url('/customer-home') }}"
                class="btn text-white rounded-pill"
                style="background: #556b16;">
                    Pesan Kembali
                </a>
            </div>
        @endif

        <p class="mb-2">
            {{ $isDelivery ? 'Delivery' : 'Pick-Up' }}
        </p>

        @if (!in_array($pesanan->status, ['completed', 'complete', 'canceled', 'cancelled']))
            <div class="p-3 rounded-3" style="background: #f4f7e8;">
                <small>Estimasi awal</small>
                <h4 class="fw-bold mb-0">
                    ± {{ $estimasiMenit }} menit
                </h4>
            </div>
        @endif
    </div>

        {{-- Penilaian: muncul setelah pesanan selesai --}}
        @if (in_array($pesanan->status, ['completed', 'complete']))
            <div class="peng-panel ulasan-panel" id="ulasan">

                @if (session('success'))
                    <div class="ulasan-ok">{{ session('success') }}</div>
                @endif

                @if ($pesanan->rating_ulasan !== null)
                    <div class="peng-title">Penilaianmu</div>

                    <div class="ulasan-static" aria-label="{{ $pesanan->rating_ulasan }} dari 5 bintang">
                        @for ($i = 1; $i <= 5; $i++)
                            <span class="{{ $i <= $pesanan->rating_ulasan ? 'on' : '' }}">★</span>
                        @endfor
                    </div>

                    <p class="peng-muted" style="margin-top: 10px;">
                        Terima kasih sudah menilai {{ $pesanan->fnbOwner?->nama_resto ?? 'restoran ini' }}.
                    </p>
                @else
                    <div class="peng-title">Beri Penilaian</div>
                    <p class="peng-muted" style="margin-bottom: 12px;">
                        Bagaimana pesananmu dari <strong>{{ $pesanan->fnbOwner?->nama_resto ?? 'restoran ini' }}</strong>?
                        Penilaianmu membantu pelanggan lain memilih.
                    </p>

                    @if (session('error'))
                        <div class="peng-warn">{{ session('error') }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="peng-warn">
                            @foreach ($errors->all() as $pesanError)
                                <div>{{ $pesanError }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('customer.ulasan.store', $pesanan->id) }}"
                        onsubmit="this.querySelector('button[type=submit]').disabled = true;">
                        @csrf

                        <div class="ulasan-stars" style="margin-bottom: 16px;">
                            @for ($i = 5; $i >= 1; $i--)
                                <input type="radio" name="rating" id="bintang{{ $i }}"
                                    value="{{ $i }}" {{ (int) old('rating') === $i ? 'checked' : '' }}
                                    required>
                                <label for="bintang{{ $i }}" title="{{ $i }} bintang">★</label>
                            @endfor
                        </div>

                        <button type="submit" class="peng-btn">Kirim Penilaian</button>
                    </form>
                @endif
            </div>
        @endif

        <div class="peng-grid">

            {{-- Kolom kiri: progress, kurir --}}
            <div class="peng-col">

@if ($isDelivery && !in_array($pesanan->status, ['canceled', 'cancelled']))
    @php
        $steps = [
            'Pesanan Dibuat',
            'Kurir Ditemukan',
            'Dalam Pengiriman',
            'Pesanan Sampai'
        ];

                        $currentStep = match ($pesanan->status) {
                            'new' => 0,
                            'assigned' => 1,
                            'picked up' => 2,
                            'completed', 'complete' => 3,
                            default => -1,
                        };
                    @endphp

                    <div class="peng-panel">
                        <div class="peng-title">Delivery Progress</div>

                        @foreach ($steps as $index => $step)
                            <div class="peng-step">
                                <div class="peng-dot {{ $index <= $currentStep ? 'done' : '' }}">
                                    {{ $index <= $currentStep ? '✓' : $index + 1 }}
                                </div>

                                <span
                                    class="peng-step-label {{ $index <= $currentStep ? 'done' : '' }} {{ $index === $currentStep ? 'now' : '' }}">
                                    {{ $step }}
                                </span>

                                @if ($index === $currentStep)
                                    <span class="peng-badge">Current</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

                @if ($isDelivery)
                    <div class="peng-panel">
                        <div class="peng-title">Your Food Hero</div>

                        @if ($kurir)
                            <p class="peng-text">{{ $kurir->username ?? $kurir->name }}</p>
                        @else
                            <p class="peng-muted">Kurir belum tersedia.</p>
                        @endif
                    </div>
                @else
                    <div class="peng-panel">
                        <div class="peng-title">Pick-Up Location</div>

                        <p class="peng-text">
                            {{ $pesanan->fnbOwner?->alamat_resto ?? '-' }}
                        </p>
                    </div>
                @endif

            </div>

            {{-- Kolom kanan: alamat dan detail pesanan --}}
            <div class="peng-col">

                @if ($isDelivery)
                    <div class="peng-panel">
                        <div class="peng-title">Delivery Address</div>

                        <p class="peng-text">
                            {{ $pesanan->alamat_pengiriman ?? '-' }}
                        </p>
                    </div>
                @endif

                <div class="peng-panel">
                    <div class="peng-title">Order Details</div>

                    <p class="peng-muted" style="margin-bottom: 6px;">
                        {{ $pesanan->fnbOwner?->nama_resto ?? 'Restoran' }}
                    </p>

                    @foreach ($pesanan->itemPesanans as $item)
                        <div class="peng-item">
                            <span>{{ $item->daftarMakanan?->nama_makanan ?? 'Makanan' }}</span>
                            <span>{{ $item->kuantitas }}x</span>
                        </div>
                    @endforeach

                    <div class="peng-total">
                        <span>Total</span>
                        <span>Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</span>
                    </div>
                </div>

            </div>
        </div>

        <div class="peng-btn-wrap">
            <a href="{{ route('customer.pengiriman', $pesanan->id) }}" class="peng-btn">
                Refresh Status
            </a>
        </div>

    {{-- Cancel Order hanya muncul dan bisa dilakukan saat status masih 'new' (Mencari Kurir / belum diambil kurir) --}}
    @if ($pesanan->status === 'new' && $pesanan->courier_user_id === null)
        <form action="{{ route('customer.pengiriman.cancel', $pesanan->id) }}"
              method="POST"
              class="mt-3"
              onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?');">
            @csrf
            <button type="submit"
                    class="btn btn-outline-danger rounded-pill w-100 py-3 fw-bold">
                Cancel Order
            </button>
        </form>
    @endif

</div>

@endsection


@push('scripts')
    @if (!in_array($pesanan->status, ['completed', 'complete', 'canceled', 'cancelled']))
        <script>
            setTimeout(function() {
                window.location.reload();
            }, 10000);
        </script>
    @endif
@endpush
