@extends('layouts.app')

@section('title', 'Customer Home')

@section('page-subtitle', 'Hello!')

@section('page-heading', 'Save the Food, now!')

@push('styles')
    <style>
        .resto-search { background: #fff; border: 2px solid #8a9f2e; border-radius: 40px; padding: 6px 16px; box-shadow: 0 4px 14px rgba(82,111,18,.18); transition: border-color .15s ease, box-shadow .15s ease; }
        .resto-search:focus-within { border-color: #526f12; box-shadow: 0 0 0 4px rgba(138,159,46,.25), 0 4px 14px rgba(82,111,18,.18); }
        .resto-search input::placeholder { color: #8a9f2e; opacity: 1; }
        .resto-location { width: 48px; height: 48px; flex-shrink: 0; border-radius: 50%; background: #fff; border: 2px solid #8a9f2e; display: inline-flex; align-items: center; justify-content: center; box-shadow: 0 4px 14px rgba(82,111,18,.18); transition: transform .15s ease; }
        .resto-location:hover { transform: scale(1.08); }
        .resto-title { color: #556b16; }
        .resto-viewall { color: #8a9f2e; font-weight: 600; font-size: 14px; }
        .resto-card { background: #fff; border: 1px solid #dfe5c8; border-radius: 24px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,.08); }
        .resto-img { height: 140px; background: #e9eed4; }
        .resto-img img { width: 100%; height: 100%; object-fit: cover; }
        .resto-body { padding: 10px 16px; }
        .resto-name { font-weight: 700; color: #556b16; }
        .resto-dist { font-size: 13px; color: #8a9f2e; }
        .resto-rating { font-size: 13px; font-weight: 700; color: #8a9f2e; }
        /* HP: 1 kolom. Tablet/laptop ke atas: kolom otomatis, min. 300px per kartu */
        .resto-grid { display: grid; grid-template-columns: 1fr; gap: 16px; }
        @media (min-width: 768px) {
            .resto-grid { grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); }
        }
        .resto-grid .resto-card { margin-bottom: 0 !important; }
        .resto-grid .resto-empty { grid-column: 1 / -1; }
    </style>
@endpush

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show custom-alert" role="alert">
            <span>{{ session('success') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex align-items-center gap-2 mb-4">
        {{-- UC01 alur a: cari makanan berdasarkan nama --}}
        <form action="{{ route('food.search') }}" method="GET" class="resto-search d-flex align-items-center flex-grow-1">
            <input type="text"
                   name="q"
                   class="form-control border-0 shadow-none bg-transparent"
                   placeholder="Search food or resto here"
                   required>

            <button type="submit" class="btn btn-link text-success p-0 pe-1" aria-label="Search">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#556b16" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
            </button>
        </form>

        {{-- UC01 alur c: ikon lokasi, tampilkan restoran terdekat --}}
        <a href="{{ route('restaurant.list', ['sort' => 'terdekat']) }}" class="resto-location" aria-label="Restoran terdekat" title="Restoran terdekat">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#556b16" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                <circle cx="12" cy="10" r="3"></circle>
            </svg>
        </a>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-5">
        <h5 class="resto-title fw-bold mb-0">Recommendation</h5>
        {{-- UC01 alur b: lihat seluruh restoran --}}
        <a href="{{ route('restaurant.list') }}" class="resto-viewall text-decoration-none">View All</a>
    </div>

    <div class="resto-grid">
    @forelse ($restorans as $resto)
        <a href="/food-list/{{ $resto->id }}" class="resto-card d-block text-decoration-none mb-3">
            <div class="resto-img">
                <img src="{{ asset($resto->gambar ?: 'assets/images/food-placeholder.svg') }}"
                     alt="{{ $resto->nama_resto }}"
                     onerror="this.onerror=null;this.src='{{ asset('assets/images/food-placeholder.svg') }}';">
            </div>
            <div class="resto-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="resto-name">{{ $resto->nama_resto }}</div>
                    @php
                        $displayDist = $resto->calculated_distance ?? $resto->jarak;
                    @endphp
                    <div class="resto-dist">
                        {{ $displayDist !== null ? number_format($displayDist, 1) . ' km' : 'Jarak belum tersedia' }}
                        &middot; {{ $resto->alamat_resto }}
                    </div>
                </div>
                <div class="resto-rating">{{ number_format($resto->rating ?? 0, 1) }} &#9733;</div>
            </div>
        </a>
    @empty
        <div class="text-center py-5 resto-empty">
            <h5 class="fw-semibold text-secondary">Belum ada restoran</h5>
        </div>
    @endforelse
    </div>
@endsection
