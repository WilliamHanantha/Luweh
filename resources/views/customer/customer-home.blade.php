@extends('layouts.app')

@section('title', 'Customer Home')

@section('page-subtitle', 'Hello!')

@section('page-heading', 'Save the Food, now!')

@push('styles')
    <style>
        .resto-search { background: #fff; border-radius: 40px; padding: 6px 16px; box-shadow: 0 2px 8px rgba(0,0,0,.12); }
        .resto-title { color: #556b16; }
        .resto-viewall { color: #8a9f2e; font-weight: 600; font-size: 14px; }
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
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show custom-alert" role="alert">
            <span>{{ session('success') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Form Search Resto --}}
    <form action="{{ url('/customer-home') }}" method="GET" class="resto-search d-flex align-items-center mb-4">
        <input type="text"
               name="search"
               class="form-control border-0 shadow-none bg-transparent"
               placeholder="Search resto here"
               value="{{ $search ?? '' }}">

        @if (!empty($search))
            <a href="{{ url('/customer-home') }}" class="text-secondary text-decoration-none px-2" title="Reset pencarian">&times;</a>
        @endif

        <button type="submit" class="btn btn-link text-success p-0 pe-1" aria-label="Search">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#556b16" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
        </button>
    </form>

    <div class="d-flex justify-content-between align-items-center mb-5">
        <h5 class="resto-title fw-bold mb-0">
            {{ !empty($search) ? 'Search Result' : 'Recommendation' }}
        </h5>
        <a href="{{ url('/customer-home') }}" class="resto-viewall text-decoration-none">View All</a>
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
                    <div class="resto-dist">{{ $resto->alamat_resto }}</div>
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
