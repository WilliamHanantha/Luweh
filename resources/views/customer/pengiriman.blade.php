@extends('layouts.app')

@section('title', 'Your Order')
@section('page-heading', 'Your Order')
@section('back-url', url('/customer-home'))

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
            default => -1
        };
    @endphp

    <div class="card border-0 shadow-sm rounded-4 p-4 mb-3">
        <h5 class="fw-bold mb-4" style="color: #556b16;">
            Delivery Progress
        </h5>

        @foreach ($steps as $index => $step)
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="rounded-circle d-flex align-items-center
                            justify-content-center flex-shrink-0"
                     style="width: 36px; height: 36px;
                            background: {{ $index <= $currentStep ? '#556b16' : '#e9eddc' }};
                            color: {{ $index <= $currentStep ? '#ffffff' : '#8a9f2e' }};">

                    {{ $index <= $currentStep ? '✓' : $index + 1 }}

                </div>

                <span style="color: {{ $index <= $currentStep ? '#556b16' : '#999999' }};
                             font-weight: {{ $index === $currentStep ? 'bold' : 'normal' }};">
                    {{ $step }}
                </span>

                @if ($index === $currentStep)
                    <span class="badge rounded-pill ms-auto"
                          style="background: #8a9f2e;">
                        Current
                    </span>
                @endif
            </div>
        @endforeach
    </div>
@endif


    @if ($isDelivery)
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-3">
            <h5 class="fw-bold">Your Food Hero</h5>

            @if ($kurir)
                <p class="mb-0">
                    {{ $kurir->username ?? $kurir->name }}
                </p>
            @else
                <p class="mb-0">
                    Kurir belum tersedia.
                </p>
            @endif
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 p-4 mb-3">
        <h5 class="fw-bold">
            {{ $isDelivery ? 'Delivery Address' : 'Pick-Up Location' }}
        </h5>

        <p class="mb-0">
            {{ $isDelivery
    ? ($pesanan->alamat_pengiriman ?? '-')
    : ($pesanan->fnbOwner?->alamat_resto ?? '-') }}
        </p>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4 mb-3">
        <h5 class="fw-bold">Order Details</h5>

        <p>{{ $pesanan->fnbOwner?->nama_resto ?? 'Restoran' }}</p>

        @foreach ($pesanan->itemPesanans as $item)
            <div class="d-flex justify-content-between py-2 border-bottom">
                <span>
                    {{ $item->daftarMakanan?->nama_makanan ?? 'Makanan' }}
                </span>
                <span>{{ $item->kuantitas }}x</span>
            </div>
        @endforeach

        <div class="d-flex justify-content-between mt-3 fw-bold">
            <span>Total</span>
            <span>
                Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
            </span>
        </div>
    </div>

    <a href="{{ route('customer.pengiriman', $pesanan->id) }}"
       class="btn text-white rounded-pill w-100 py-3 fw-bold"
       style="background: #556b16;">
        Refresh Status
    </a>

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
            setTimeout(function () {
                window.location.reload();
            }, 10000);
        </script>
    @endif
@endpush
