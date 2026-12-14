@extends('layouts.app')

@section('title', 'Restaurant List')

@section('page-subtitle', $terdekat ? 'Nearest to you' : 'All restaurants')

@section('page-heading', 'Restaurant List')

@section('back-url', url('/customer-home'))

@push('styles')
    <style>
        .list-tabs { display: flex; gap: 8px; margin-bottom: 24px; }
        .list-tab { padding: 6px 18px; border-radius: 40px; font-size: 14px; font-weight: 600; text-decoration: none; border: 1px solid #8a9f2e; color: #556b16; background: #fff; }
        .list-tab.active { background: #8a9f2e; color: #fff; }
        .resto-card { background: #fff; border: 1px solid #dfe5c8; border-radius: 24px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,.08); }
        .resto-img { height: 140px; background: #e9eed4; }
        .resto-img img { width: 100%; height: 100%; object-fit: cover; }
        .resto-body { padding: 10px 16px; }
        .resto-name { font-weight: 700; color: #556b16; }
        .resto-dist { font-size: 13px; color: #8a9f2e; }
        .resto-rating { font-size: 13px; font-weight: 700; color: #8a9f2e; }
    </style>
@endpush

@section('content')
    {{-- Pilih urutan: semua restoran (rating) atau terdekat (jarak) --}}
    <div class="list-tabs">
        <a href="{{ route('restaurant.list') }}" class="list-tab {{ $terdekat ? '' : 'active' }}">All</a>
        <a href="{{ route('restaurant.list', ['sort' => 'terdekat']) }}" class="list-tab {{ $terdekat ? 'active' : '' }}">Nearest</a>
    </div>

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
                    <div class="resto-dist">
                        {{ $resto->calculated_distance !== null ? number_format($resto->calculated_distance, 1) . ' km' : 'Jarak belum tersedia' }}
                        &middot; {{ $resto->alamat_resto }}
                    </div>
                </div>
                <div class="resto-rating">{{ number_format($resto->rating ?? 0, 1) }} &#9733;</div>
            </div>
        </a>
    @empty
        <div class="text-center py-5">
            <h5 class="fw-semibold text-secondary">Belum ada restoran</h5>
        </div>
    @endforelse
@endsection
