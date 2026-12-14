@extends('layouts.app')

@section('title', 'Search')

@section('page-subtitle', 'Hasil pencarian "' . $keyword . '"')

@section('page-heading', 'Search Result')

@section('back-url', url('/customer-home'))

@push('styles')
    <style>
        /* Tampilan saat hasil kosong: warna dan tombol mengikuti tema Food List */
        .empty-title { color: #556b16; font-weight: 800; font-size: 20px; margin-bottom: 6px; }
        .empty-desc { color: #8a9f2e; font-size: 14px; margin-bottom: 20px; }
        .btn-luweh { display: inline-block; background: #ffd62e; color: #4f6a12; border: 0; border-radius: 30px; padding: 12px 32px; font-weight: 800; letter-spacing: .5px; text-decoration: none; box-shadow: 0 4px 10px rgba(0,0,0,.2); transition: transform .15s ease, box-shadow .15s ease; }
        .btn-luweh:hover { transform: translateY(-2px); box-shadow: 0 6px 14px rgba(0,0,0,.25); color: #4f6a12; }
        .btn-luweh:active { transform: translateY(0); }

        /* Kartu restoran: sama seperti Customer Home */
        .resto-card { background: #fff; border: 1px solid #dfe5c8; border-radius: 24px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,.08); }
        .resto-img { height: 140px; background: #e9eed4; }
        .resto-img img { width: 100%; height: 100%; object-fit: cover; }
        .resto-body { padding: 10px 16px; }
        .resto-name { font-weight: 700; color: #556b16; }
        .resto-dist { font-size: 13px; color: #8a9f2e; }
        .resto-rating { font-size: 13px; font-weight: 700; color: #8a9f2e; }

        /* Kartu makanan: sama seperti Food List */
        .food-card { display: flex; justify-content: space-between; gap: 12px; background: #eef2e2; border: 1px solid #dfe5c8; border-radius: 32px; padding: 16px 20px; box-shadow: 0 2px 6px rgba(0,0,0,.1); text-decoration: none; }
        .food-card:hover { box-shadow: 0 4px 12px rgba(0,0,0,.15); }
        .food-info { flex: 1; min-width: 0; display: flex; flex-direction: column; justify-content: space-between; }
        .food-name { font-size: 20px; font-weight: 800; color: #4f6a12; margin: 0 0 4px; }
        .food-resto { font-size: 13px; font-weight: 700; color: #556b16; margin-bottom: 4px; }
        .food-desc { font-size: 13px; color: #6b7a3a; margin-bottom: 8px; }
        .food-meta { font-weight: 700; color: #8a9f2e; }
        .food-img { width: 72px; height: 72px; max-width: 72px; border-radius: 50%; object-fit: cover; background: #6b8a1f; flex-shrink: 0; align-self: center; }

        /* HP: 1 kolom. Tablet/laptop ke atas: kolom otomatis */
        .result-grid { display: grid; grid-template-columns: 1fr; gap: 16px; margin-bottom: 32px; }
        @media (min-width: 768px) {
            .result-grid { grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); }
        }

        /* Judul bagian hasil: Restoran dan Makanan */
        .section-title { color: #556b16; font-weight: 800; font-size: 18px; margin: 4px 0 12px; }
    </style>
@endpush

@section('content')
    @if ($restorans->isEmpty() && $makanans->isEmpty())
        <div class="text-center py-5">
            <h5 class="empty-title">"{{ $keyword }}" tidak ditemukan</h5>
            <p class="empty-desc">Coba kata kunci lain, misalnya nama makanan atau nama restoran.</p>
            <a href="{{ url('/customer-home') }}" class="btn-luweh">Kembali ke Customer Home</a>
        </div>
    @else
        {{-- Restoran yang cocok --}}
        @if ($restorans->isNotEmpty())
            <h5 class="section-title">Restoran ({{ $restorans->count() }})</h5>
            <div class="result-grid">
                @foreach ($restorans as $resto)
                    <a href="/food-list/{{ $resto->id }}" class="resto-card d-block text-decoration-none">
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
                @endforeach
            </div>
        @endif

        {{-- Makanan yang cocok: diarahkan ke Food List restoran penjualnya --}}
        @if ($makanans->isNotEmpty())
            <h5 class="section-title">Makanan ({{ $makanans->count() }})</h5>
            <div class="result-grid">
                @foreach ($makanans as $makanan)
                    <a href="/food-list/{{ $makanan->penjual_id }}" class="food-card">
                        <div class="food-info">
                            <div>
                                <h4 class="food-name">{{ $makanan->nama_makanan }}</h4>
                                <div class="food-resto">{{ $makanan->penjual->nama_resto ?? 'Restaurant' }}</div>
                                <div class="food-desc">{{ $makanan->deskripsi }}</div>
                            </div>
                            <div class="food-meta">
                                Rp {{ number_format($makanan->harga, 0, ',', '.') }} &middot; Stok {{ $makanan->stok }}
                            </div>
                        </div>

                        <img src="{{ asset($makanan->image ?: 'assets/images/food-placeholder.svg') }}"
                             alt="{{ $makanan->nama_makanan }}" class="food-img"
                             onerror="this.onerror=null;this.src='{{ asset('assets/images/food-placeholder.svg') }}';">
                    </a>
                @endforeach
            </div>
        @endif
    @endif
@endsection
