@extends('layouts.app')

@section('title', 'Activity')
@section('page-heading', 'Activity')
@section('back-url', url('/customer-home'))

@section('content')

    <div class="container py-3" style="max-width: 850px;">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-4 mb-3" role="alert">
                <span>{{ session('success') }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- UC08: Notifikasi pelanggan --}}
        <h4 class="fw-bold mb-3" style="color: #556b16;">
            Notifications
        </h4>

        @forelse ($notifikasis as $notifikasi)
            <form action="{{ route('customer.notifikasi.read', $notifikasi->id) }}" method="POST" class="mb-3 js-notifikasi-form">
                @csrf

                <button type="submit" class="card w-100 text-start rounded-4 p-4 shadow-sm"
                    style="border: 1px solid #dfe5c8;
                           background: {{ $notifikasi->read_at ? '#ffffff' : '#f4f7e8' }};">

                    <div class="d-flex align-items-center gap-3">

                        <div class="rounded-circle d-flex align-items-center
                                justify-content-center flex-shrink-0"
                            style="width: 48px; height: 48px;
                                background: #556b16; color: white;">
                            ✓
                        </div>

                        <div class="flex-grow-1">

                            <h5 class="fw-bold mb-1" style="color: #556b16;">
                                Pesanan Sudah Sampai!
                            </h5>

                            <p class="mb-1">
                                {{ $notifikasi->pesan }}
                            </p>

                            <p class="small mb-1">
                                {{ $notifikasi->pesanan?->fnbOwner?->nama_resto ?? 'Restoran' }}
                            </p>

                            <small class="text-muted">
                                {{ $notifikasi->created_at->diffForHumans() }}
                            </small>

                        </div>

                        @if (!$notifikasi->read_at)
                            <span class="badge rounded-pill" style="background: #8a9f2e;">
                                New
                            </span>
                        @endif

                    </div>

                    <div class="text-end mt-3 fw-bold" style="color: #556b16;">
                        View Your Order &rarr;
                    </div>

                </button>
            </form>

        @empty

            <div class="card rounded-4 p-4 mb-3 text-center" style="border: 1px dashed #c9d49a;">

                <h5 style="color: #556b16;">
                    Belum ada notifikasi
                </h5>

                <p class="text-muted mb-0">
                    Notifikasi pesanan sampai akan muncul di sini.
                </p>

            </div>
        @endforelse


        {{-- Riwayat dan status pesanan pelanggan --}}
        <h4 class="fw-bold mt-5 mb-3" style="color: #556b16;">
            Your Orders
        </h4>

        @forelse ($pesanans as $pesanan)
            @php
                $status = match ($pesanan->status) {
                    'new' => $pesanan->metode_pengiriman === 'Delivery'
                        ? 'Mencari Kurir' : 'Pesanan Diterima',
                    'assigned' => 'Kurir Ditemukan',
                    'picked up' => 'Dalam Pengiriman',
                    'completed', 'complete' => 'Pesanan Sampai',
                    'canceled', 'cancelled' => 'Pesanan Dibatalkan',
                    default => $pesanan->status,
                };
                $isCanceled = in_array($pesanan->status, ['canceled', 'cancelled']);
            @endphp

            <div class="card border-0 rounded-4 shadow-sm p-4 mb-3">

                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        Order #{{ $pesanan->id }}
                        @if ($pesanan->created_at)
                            &middot; {{ $pesanan->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                        @endif
                    </small>

                    <span class="badge rounded-pill" style="background: {{ $isCanceled ? '#dc3545' : '#8a9f2e' }};">
                        {{ $status }}
                    </span>
                </div>

                <h5 class="fw-bold mt-2" style="color: #556b16;">
                    {{ $pesanan->fnbOwner?->nama_resto ?? 'Restoran' }}
                </h5>

                <p class="mb-1">
                    {{ $pesanan->metode_pengiriman }}
                </p>

                <p class="fw-bold">
                    Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                </p>

                <a href="{{ route('customer.pengiriman', $pesanan->id) }}" class="btn rounded-pill text-white fw-bold"
                    style="background: #556b16;">
                    View Your Order
                </a>

            </div>
        @empty
                <div class="card rounded-4 p-4 text-center" style="border: 1px dashed #c9d49a;">

                    <h5 style="color: #556b16;">
                        Belum ada pesanan
                    </h5>

                    <p class="text-muted">
                        Pesanan yang kamu buat akan muncul di sini.
                    </p>

                    <a href="{{ url('/customer-home') }}" class="btn rounded-pill text-white" style="background: #556b16;">
                        Order Now
                    </a>

                </div>
        @endforelse

    </div>

@endsection

@push('scripts')
    <script>
        let isNavigatingFromActivity = false;

        const activityReloadTimer = setInterval(function() {
            if (!isNavigatingFromActivity && document.visibilityState === 'visible') {
                window.location.reload();
            }
        }, 10000);

        document.querySelectorAll('.js-notifikasi-form').forEach(function(form) {
            form.addEventListener('submit', function(e) {
                if (isNavigatingFromActivity) {
                    e.preventDefault();
                    return;
                }

                isNavigatingFromActivity = true;
                clearInterval(activityReloadTimer);

                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                }
            });
        });
    </script>
@endpush
