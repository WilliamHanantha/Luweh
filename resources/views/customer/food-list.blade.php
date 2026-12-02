@extends('layouts.app')

@section('title', 'Food List')

@section('back-url', url('/customer-home'))

@section('page-subtitle', $restoran->nama_resto)

@section('page-heading', 'Food List')

@push('styles')
    <style>
        .food-card { display: flex; justify-content: space-between; gap: 12px; background: #eef2e2; border: 1px solid #dfe5c8; border-radius: 32px; padding: 16px 20px; margin-bottom: 16px; box-shadow: 0 2px 6px rgba(0,0,0,.1); }
        .food-info { flex: 1; min-width: 0; display: flex; flex-direction: column; justify-content: space-between; }
        .food-name { font-size: 20px; font-weight: 800; color: #4f6a12; margin: 0 0 4px; }
        .food-desc { font-size: 13px; color: #6b7a3a; margin-bottom: 8px; }
        .food-meta { font-weight: 700; color: #8a9f2e; }
        .food-side { display: flex; flex-direction: column; align-items: flex-end; justify-content: space-between; gap: 10px; flex-shrink: 0; }
        .food-img { width: 72px; height: 72px; max-width: 72px; border-radius: 50%; object-fit: cover; background: #6b8a1f; }

        .food-add { width: 38px; height: 38px; border-radius: 50%; border: 0; background: #ffd62e; color: #4f6a12; font-size: 24px; font-weight: 800; line-height: 1; padding: 0; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; box-shadow: 0 3px 6px rgba(0,0,0,.2); transition: transform .15s ease, box-shadow .15s ease; }
        .food-add:hover { transform: scale(1.1); box-shadow: 0 5px 10px rgba(0,0,0,.25); }
        .food-add:active { transform: scale(.95); }
        .food-add:focus-visible { outline: 3px solid #556b16; outline-offset: 2px; }

        .food-buy { display: block; width: 220px; margin: 28px auto 40px; text-align: center; background: #ffd62e; color: #4f6a12; border: 0; border-radius: 30px; padding: 12px 0; font-weight: 800; letter-spacing: .5px; text-decoration: none; cursor: pointer; box-shadow: 0 4px 10px rgba(0,0,0,.2); transition: transform .15s ease, box-shadow .15s ease; }
        .food-buy:hover { transform: translateY(-2px); box-shadow: 0 6px 14px rgba(0,0,0,.25); color: #4f6a12; }
        .food-buy:active { transform: translateY(0); }
    </style>
@endpush

@section('content')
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

                {{-- Tombol + awal (saat qty == 0) --}}
                <button type="button"
                        class="food-add js-btn-init {{ $initQty > 0 ? 'd-none' : '' }}"
                        aria-label="Tambah ke keranjang">+</button>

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
        <div class="text-center py-5">
            <h5 class="fw-semibold text-secondary">Belum ada makanan</h5>
        </div>
    @endforelse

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
