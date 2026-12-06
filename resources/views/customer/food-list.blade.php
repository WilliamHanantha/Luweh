@extends('layouts.app')

@section('title', 'Food List')

@section('back-url', url('/customer-home'))

@section('page-subtitle', $restoran->nama_resto)

@section('page-heading', 'Food List')

@push('styles')
    <style>
        .food-card { display: flex; justify-content: space-between; gap: 16px; background: #eef2e2; border: 1px solid #dfe5c8; border-radius: 32px; padding: 16px 20px; box-shadow: 0 2px 6px rgba(0,0,0,.1); }
        .food-info { flex: 1; min-width: 0; display: flex; flex-direction: column; justify-content: space-between; }
        .food-name { font-size: 20px; font-weight: 800; color: #4f6a12; margin: 0 0 4px; }
        .food-desc { font-size: 13px; color: #6b7a3a; margin-bottom: 8px; }
        .food-meta { font-weight: 700; color: #8a9f2e; }
        .food-side { display: flex; flex-direction: column; align-items: flex-end; justify-content: space-between; gap: 10px; flex-shrink: 0; }
        /* Foto makanan: 96px di HP, 120px di tablet/laptop */
        .food-img { width: 96px; height: 96px; max-width: 96px; border-radius: 50%; object-fit: cover; background: #6b8a1f; border: 3px solid #fff; box-shadow: 0 3px 8px rgba(0,0,0,.15); }

        /* HP: 1 kolom. Tablet/laptop ke atas: kolom otomatis, min. 340px per kartu */
        .food-grid { display: grid; grid-template-columns: 1fr; gap: 16px; }
        @media (min-width: 768px) {
            .food-grid { grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); }
            .food-img { width: 120px; height: 120px; max-width: 120px; }
        }
        .food-grid .food-empty { grid-column: 1 / -1; }

        .food-add { width: 38px; height: 38px; border-radius: 50%; border: 0; background: #ffd62e; color: #4f6a12; font-size: 24px; font-weight: 800; line-height: 1; padding: 0; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; box-shadow: 0 3px 6px rgba(0,0,0,.2); transition: transform .15s ease, box-shadow .15s ease; }
        .food-add:hover { transform: scale(1.1); box-shadow: 0 5px 10px rgba(0,0,0,.25); }
        .food-add:active { transform: scale(.95); }
        .food-add:focus-visible { outline: 3px solid #556b16; outline-offset: 2px; }

        .food-buy { display: block; width: 220px; margin: 28px auto 40px; text-align: center; background: #ffd62e; color: #4f6a12; border: 0; border-radius: 30px; padding: 12px 0; font-weight: 800; letter-spacing: .5px; text-decoration: none; cursor: pointer; box-shadow: 0 4px 10px rgba(0,0,0,.2); transition: transform .15s ease, box-shadow .15s ease; }
        .food-buy:hover { transform: translateY(-2px); box-shadow: 0 6px 14px rgba(0,0,0,.25); color: #4f6a12; }
        .food-buy:active { transform: translateY(0); }
        .resto-info { background: #fff; border: 1px solid #dfe5c8; border-radius: 24px; padding: 14px 20px; margin-bottom: 20px; box-shadow: 0 2px 6px rgba(0,0,0,.08); }
        .resto-info-name { font-size: 22px; font-weight: 800; color: #4f6a12; margin: 0; }
        .resto-info-meta { font-size: 13px; color: #8a9f2e; }
        .resto-info-rating { font-size: 15px; font-weight: 800; color: #8a9f2e; white-space: nowrap; }
    </style>
@endpush

@section('content')
    {{-- Info restoran yang dipilih --}}
    <div class="resto-info d-flex justify-content-between align-items-center gap-3">
        <div>
            <h3 class="resto-info-name">{{ $restoran->nama_resto }}</h3>
            <div class="resto-info-meta">
                {{ $restoran->jarak !== null ? number_format($restoran->jarak, 1) . ' km' : 'Jarak belum tersedia' }}
                &middot; {{ $restoran->alamat_resto }}
            </div>
        </div>
        <div class="resto-info-rating">{{ number_format($restoran->rating ?? 0, 1) }} &#9733;</div>
    </div>

    <div class="food-grid">
    @forelse ($makanans as $makanan)
        @php
            $initQty = (int) ($keranjangQty[$makanan->id] ?? 0);
        @endphp
        <div class="food-card" data-food-id="{{ $makanan->id }}" data-max-stok="{{ (int) $makanan->stok }}">
            <div class="food-info">
                <div>
                    <h4 class="food-name">{{ $makanan->nama_makanan }}</h4>
                    <div class="food-desc">{{ $makanan->deskripsi }}</div>
                </div>
                <div class="food-meta">
                    Rp {{ number_format($makanan->harga, 0, ',', '.') }} &middot; Stok {{ $makanan->stok }}
                </div>
            </div>

            <div class="food-side">
                <img src="{{ asset($makanan->image ?: 'assets/images/food-placeholder.svg') }}"
                     alt="{{ $makanan->nama_makanan }}" class="food-img"
                     onerror="this.onerror=null;this.src='{{ asset('assets/images/food-placeholder.svg') }}';">

                {{-- Tombol tambah ke keranjang (ikon keranjang +), tampil saat qty == 0 --}}
                <button type="button"
                        class="food-add js-btn-init {{ $initQty > 0 ? 'd-none' : '' }}"
                        aria-label="Tambah ke keranjang" title="Tambah ke keranjang">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#4f6a12" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="20" r="1.4"></circle>
                        <circle cx="18" cy="20" r="1.4"></circle>
                        <path d="M2 3h3l2.6 12.4a1.5 1.5 0 0 0 1.5 1.2h8.6a1.5 1.5 0 0 0 1.5-1.2L21 7H6.2"></path>
                        <line x1="13" y1="9" x2="13" y2="14"></line>
                        <line x1="10.5" y1="11.5" x2="15.5" y2="11.5"></line>
                    </svg>
                </button>

                {{-- 3-widget counter: - angka + (saat qty > 0), border hijau tema --}}
                <div class="quantity-control d-flex align-items-center js-qty-box {{ $initQty > 0 ? '' : 'd-none' }}">
                    <button type="button" class="btn-qty js-btn-minus" aria-label="Kurangi jumlah">
                        <svg width="12" height="12" viewBox="0 0 16 16" fill="currentColor">
                            <rect y="7" width="16" height="2" rx="1" fill="#7ea32e" />
                        </svg>
                    </button>

                    <span class="qty-number js-qty-text">{{ $initQty }}</span>

                    <button type="button" class="btn-qty js-btn-plus" aria-label="Tambah jumlah">
                        <svg width="12" height="12" viewBox="0 0 16 16" fill="currentColor">
                            <rect y="7" width="16" height="2" rx="1" fill="#7ea32e" />
                            <rect x="7" width="2" height="16" rx="1" fill="#7ea32e" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-5 food-empty">
            <h5 class="fw-semibold text-secondary">Belum ada makanan</h5>
        </div>
    @endforelse
    </div>

    <form id="beliForm" action="/beli" method="POST">
        @csrf
        <input type="hidden" name="restoran_id" value="{{ $restoran->id }}">
        <div id="beliInputs"></div>
        <button type="submit" class="food-buy">Beli</button>
    </form>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const quantities = {};
            const cards = document.querySelectorAll('.food-card[data-food-id]');

            cards.forEach(function (card) {
                const foodId = card.dataset.foodId;
                const maxStok = parseInt(card.dataset.maxStok, 10) || 0;
                const btnInit = card.querySelector('.js-btn-init');
                const qtyBox = card.querySelector('.js-qty-box');
                const btnMinus = card.querySelector('.js-btn-minus');
                const btnPlus = card.querySelector('.js-btn-plus');
                const qtyText = card.querySelector('.js-qty-text');

                let qty = parseInt(qtyText.textContent, 10) || 0;
                if (qty > 0) {
                    quantities[foodId] = qty;
                }

                function syncCard() {
                    if (qty <= 0) {
                        qty = 0;
                        delete quantities[foodId];
                        btnInit.classList.remove('d-none');
                        qtyBox.classList.add('d-none');
                    } else {
                        quantities[foodId] = qty;
                        qtyText.textContent = qty;
                        btnInit.classList.add('d-none');
                        qtyBox.classList.remove('d-none');
                        btnPlus.style.opacity = qty >= maxStok ? '0.4' : '1';
                    }
                }

                btnInit.addEventListener('click', function () {
                    if (maxStok <= 0) {
                        alert('Stok makanan habis.');
                        return;
                    }
                    qty = 1;
                    syncCard();
                });

                btnPlus.addEventListener('click', function () {
                    if (qty < maxStok) {
                        qty++;
                        syncCard();
                    }
                });

                btnMinus.addEventListener('click', function () {
                    if (qty > 0) {
                        qty--;
                        syncCard();
                    }
                });
            });

            const beliForm = document.getElementById('beliForm');
            const beliInputs = document.getElementById('beliInputs');

            beliForm.addEventListener('submit', function (e) {
                const entries = Object.entries(quantities).filter(([, q]) => q > 0);
                if (entries.length === 0) {
                    e.preventDefault();
                    alert('Tambahkan makanan terlebih dahulu.');
                    return;
                }

                beliInputs.innerHTML = '';
                entries.forEach(function ([foodId, q]) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'items[' + foodId + ']';
                    input.value = q;
                    beliInputs.appendChild(input);
                });
            });
        });
    </script>

    @if (session('pesan'))
        <script>alert(@json(session('pesan')));</script>
    @endif
@endpush
