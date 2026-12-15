@extends('layouts.app')

@section('title', 'Activity')
@section('page-heading', 'Activity')
@section('back-url', url('/customer-home'))

@push('styles')
    <style>
        .activity-tabs {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 6px;
            padding: 5px;
            background: #eef2df;
            border-radius: 24px;
        }

        .activity-tab {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
            padding: 11px 6px;
            border-radius: 20px;
            font-weight: 700;
            font-size: .95rem;
            color: #556b16;
            text-decoration: none;
            text-align: center;
        }

        .activity-tab.active, .activity-tab.active:hover {
            background: #556b16;
            color: #fff;
        }

        .activity-tab:hover { color: #40520e; }
        .activity-count { background: #ffd62e; color: #40520e; }
        .activity-filter { color: #556b16; border: 1px solid #c9d49a; }
        .activity-filter.active, .activity-filter.active:hover {
            color: #556b16;
            background: #ffd62e;
            border-color: #ffd62e;
        }
        .activity-wrap .pagination { flex-wrap: wrap; }
        .activity-wrap .page-link { color: #556b16; }
        .activity-wrap .page-item.active .page-link {
            color: white;
            background: #556b16;
            border-color: #556b16;
        }
    </style>
@endpush

@section('content')

    <div class="container py-3 activity-wrap" style="max-width: 850px;">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-4 mb-3" role="alert">
                <span>{{ session('success') }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Navigasi terpisah: pesanan tidak terdorong oleh notifikasi. --}}
        <nav class="activity-tabs mb-4" aria-label="Activity navigation">
            <a href="{{ route('customer.activity', ['tab' => 'orders']) }}"
                class="activity-tab {{ $activeTab === 'orders' ? 'active' : '' }}"
                @if ($activeTab === 'orders') aria-current="page" @endif>
                Your Orders
            </a>
            <a href="{{ route('customer.activity', ['tab' => 'notifications']) }}"
                class="activity-tab {{ $activeTab === 'notifications' ? 'active' : '' }}"
                @if ($activeTab === 'notifications') aria-current="page" @endif>
                Notifications
                @if ($unreadCount > 0)
                    <span class="badge rounded-pill activity-count">{{ $unreadCount > 99 ? '99+' : $unreadCount }}</span>
                    <span class="visually-hidden">notifikasi belum dibaca</span>
                @endif
            </a>
        </nav>

        @if ($activeTab === 'orders')
        {{-- Riwayat dan status pesanan pelanggan --}}
        <h4 class="fw-bold mb-3" style="color: #556b16;">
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

                <a href="{{ route('customer.pengiriman', $pesanan->id) }}" class="btn rounded-pill fw-bold"
                style="background: #ffd62e; color: #556b16;">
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


        {{ $pesanans->links('pagination::bootstrap-5') }}

        @else

        {{-- UC08: Notifikasi pelanggan --}}
        <h4 class="fw-bold mb-3" style="color: #556b16;">
            Notifications
        </h4>


        <div class="d-flex flex-wrap gap-2 mb-3" aria-label="Filter notifikasi">
            <a href="{{ route('customer.activity', ['tab' => 'notifications', 'filter' => 'unread']) }}"
                class="btn btn-sm rounded-pill px-3 activity-filter {{ $notificationFilter === 'unread' ? 'active' : '' }}"
                @if ($notificationFilter === 'unread') aria-current="page" @endif>
                Belum Dibaca ({{ $unreadCount }})
            </a>
            <a href="{{ route('customer.activity', ['tab' => 'notifications', 'filter' => 'all']) }}"
                class="btn btn-sm rounded-pill px-3 activity-filter {{ $notificationFilter === 'all' ? 'active' : '' }}"
                @if ($notificationFilter === 'all') aria-current="page" @endif>
                Semua
            </a>
        </div>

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
                    {{ $notificationFilter === 'unread' ? 'Tidak ada notifikasi baru' : 'Belum ada notifikasi' }}
                </h5>

                <p class="text-muted mb-0">
                    {{ $notificationFilter === 'unread' ? 'Notifikasi yang telah dibaca dapat dilihat melalui filter Semua.' : 'Notifikasi pesanan sampai akan muncul di sini.' }}
                </p>

            </div>
        @endforelse

        {{ $notifikasis->links('pagination::bootstrap-5') }}

        @endif

    </div>

@endsection

@push('scripts')
    <script>
        let isNavigatingFromActivity = false;

        let activityReloadTimer = null;

        {{-- Refresh otomatis hanya pada halaman pertama Orders atau notifikasi baru. --}}
        @if (($activeTab === 'orders' && $pesanans->onFirstPage()) ||
            ($activeTab === 'notifications' && $notificationFilter === 'unread' && $notifikasis->onFirstPage()))
            activityReloadTimer = setInterval(function() {
                if (!isNavigatingFromActivity && document.visibilityState === 'visible') {
                    window.location.reload();
                }
            }, 10000);
        @endif

        document.querySelectorAll('.activity-wrap a').forEach(function(link) {
            link.addEventListener('click', function(event) {
                if (event.button === 0 && !event.ctrlKey && !event.metaKey && !event.shiftKey && !event.altKey) {
                    isNavigatingFromActivity = true;
                    clearInterval(activityReloadTimer);
                }
            });
        });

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
