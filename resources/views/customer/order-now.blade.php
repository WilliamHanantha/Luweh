@extends('layouts.app')

@section('title', 'Order Now')

@section('back-url', $kembaliUrl)

@section('page-heading', 'Order Now')

@push('styles')
    <style>
        /* ===== Daftar makanan: HP 1 kolom, layar lebar kartu berjejer (min. 380px per kartu) ===== */
        .order-items {
            display: grid;
            grid-template-columns: 1fr;
            gap: 14px;
            margin-bottom: 24px;
        }

        @media (min-width: 768px) {
            .order-items {
                grid-template-columns: repeat(auto-fit, minmax(420px, 1fr));
            }
        }

        .order-items .order-card {
            margin-bottom: 0;
        }

        /* ===== Tata letak: HP 1 kolom, laptop 2 kolom (daftar | ringkasan) ===== */
        .order-layout {
            display: grid;
            grid-template-columns: 1fr;
            gap: 24px;
            align-items: start;
        }

        @media (min-width: 992px) {
            .order-layout {
                grid-template-columns: minmax(0, 1fr) 400px;
                gap: 32px;
            }

            .order-aside {
                position: sticky;
                top: 24px;
            }
        }

        .order-resto {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #4f6a12;
            font-weight: 800;
            font-size: 20px;
            margin-bottom: 16px;
        }

        .order-resto-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #556b16;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* ===== Kartu makanan ===== */
        .order-card {
            display: flex;
            align-items: center;
            gap: 18px;
            background: #eef2e2;
            border: 1px solid #dfe5c8;
            border-radius: 24px;
            padding: 16px 20px;
            margin-bottom: 14px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, .08);
        }

        .order-img {
            width: 92px;
            height: 92px;
            flex-shrink: 0;
            border-radius: 50%;
            object-fit: cover;
            background: #6b8a1f;
            border: 3px solid #fff;
            box-shadow: 0 3px 8px rgba(0, 0, 0, .15);
        }

        .order-info {
            flex: 1;
            min-width: 0;
        }

        .order-name {
            font-size: 19px;
            font-weight: 800;
            color: #4f6a12;
            margin: 0 0 4px;
        }

        .order-price {
            font-size: 14px;
            color: #6b7a3a;
        }

        .order-stock {
            display: inline-block;
            font-size: 12px;
            font-weight: 700;
            color: #556b16;
            background: #dfe8bf;
            border-radius: 20px;
            padding: 2px 10px;
            margin-top: 6px;
        }

        .order-right {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 10px;
            flex-shrink: 0;
        }

        .order-subtotal {
            font-size: 17px;
            font-weight: 800;
            color: #4f6a12;
            white-space: nowrap;
        }

        /* Tombol + / − (36px agar mudah ditekan di HP) */
        .qty {
            display: flex;
            align-items: center;
            gap: 6px;
            background: #fff;
            border: 1.5px solid #c9d49a;
            border-radius: 30px;
            padding: 3px;
        }

        .qty form {
            margin: 0;
        }

        .qty-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 0;
            background: #8a9f2e;
            color: #fff;
            font-size: 20px;
            font-weight: 700;
            line-height: 1;
            cursor: pointer;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background .15s ease, transform .15s ease;
        }

        .qty-btn:hover:not(:disabled) {
            background: #556b16;
            transform: scale(1.06);
        }

        .qty-btn:disabled {
            opacity: .35;
            cursor: not-allowed;
        }

        .qty-num {
            min-width: 28px;
            text-align: center;
            font-size: 16px;
            font-weight: 800;
            color: #4f6a12;
        }

        /* ===== Ringkasan (kolom kanan) ===== */
        .panel {
            background: #fff;
            border: 1px solid #dfe5c8;
            border-radius: 24px;
            padding: 18px 20px;
            margin-bottom: 16px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .08);
        }

        .panel-title {
            font-size: 15px;
            font-weight: 800;
            color: #556b16;
            margin-bottom: 12px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            font-size: 14px;
            color: #556b16;
            margin-bottom: 8px;
        }

        .summary-row span:first-child {
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .summary-row.total {
            font-size: 18px;
            font-weight: 800;
            color: #4f6a12;
            margin: 12px 0 0;
            padding-top: 12px;
            border-top: 1.5px dashed #c9d49a;
        }

        .summary-note {
            display: flex;
            gap: 8px;
            align-items: flex-start;
            font-size: 12px;
            color: #556b16;
            background: #f4f7e8;
            border-radius: 12px;
            padding: 8px 10px;
            margin-top: 12px;
        }

        /* Alamat */
        .address-row {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .address-icon {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #556b16;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .address-value {
            flex: 1;
            min-width: 0;
            font-size: 14px;
            font-weight: 700;
            color: #4f6a12;
            line-height: 1.4;
            word-break: break-word;
            padding-top: 8px;
        }

        .address-empty {
            color: #b0892b;
        }

        .btn-edit-addr {
            background: #fff;
            border: 1.5px solid #8a9f2e;
            color: #556b16;
            border-radius: 20px;
            padding: 4px 14px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            flex-shrink: 0;
            margin-top: 4px;
        }

        .btn-edit-addr:hover {
            background: #8a9f2e;
            color: #fff;
        }

        /* Tombol & kolom form alamat: mengikuti warna tema LUWEH */
        .addr-input:focus {
            border-color: #8a9f2e;
            box-shadow: 0 0 0 3px rgba(138, 159, 46, .25);
        }

        .btn-addr-save {
            background: #556b16;
            color: #fff;
            border: 0;
            border-radius: 20px;
            padding: 6px 18px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: background .15s ease;
        }

        .btn-addr-save:hover {
            background: #465910;
        }

        .btn-addr-cancel {
            background: #fff;
            color: #556b16;
            border: 1.5px solid #c9d49a;
            border-radius: 20px;
            padding: 6px 18px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-addr-cancel:hover {
            border-color: #8a9f2e;
            background: #f4f7e8;
        }

        /* Pilihan metode pengiriman */
        .method-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .method-grid form {
            margin: 0;
        }

        .method-btn {
            width: 100%;
            height: 100%;
            background: #556b16;
            color: #fff;
            border: 0;
            border-radius: 20px;
            padding: 16px 10px;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, .18);
            transition: transform .15s ease, background .15s ease;
        }
        /* Tombol metode kuning, sama seperti tombol Beli di Food List */
        .method-btn {
            background: #ffd62e;
            color: #4f6a12;
            border: 0;
            box-shadow: 0 4px 10px rgba(0, 0, 0, .2);
        }

        .method-btn:hover {
            background: #ffd62e;
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(0, 0, 0, .25);
        }

        /* Ikon: lingkaran hijau tua dengan gambar kuning */
        .method-btn .method-icon {
            background: #556b16;
        }

        .method-btn .method-icon svg {
            fill: #ffd62e;
        }

        .method-btn .method-desc {
            color: #556b16;
            opacity: 1;
        }

        /* Tombol Delivery mati (restoran lebih dari batas jarak) */
        .method-btn:disabled,
        .method-btn:disabled:hover {
            background: #ecebe2;
            color: #9a9f8a;
            transform: none;
            box-shadow: none;
            cursor: not-allowed;
        }

        .method-btn:disabled .method-icon {
            background: #d9dccd;
        }

        .method-btn:disabled .method-icon svg {
            fill: #9a9f8a;
        }

        .method-btn:disabled .method-desc {
            color: #9a9f8a;
        }

                /* Teks tombol metode lebih tegas agar mudah dibaca */
        .method-btn .method-name {
            font-size: 16px;
            color: #3f5410;
        }

        .method-btn .method-desc {
            font-size: 12.5px;
            font-weight: 600;
            color: #3f5410;
            line-height: 1.35;
        }

        /* Tombol mati: tetap pudar, tapi teks alasan tetap terbaca */
        .method-btn:disabled .method-name {
            color: #6b705e;
        }

        .method-btn:disabled .method-desc {
            color: #6b705e;
        }

        .method-icon {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: #ffd62e;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 2px;
        }

        .method-name {
            font-weight: 800;
            font-size: 15px;
        }

        .method-desc {
            font-size: 11px;
            opacity: .85;
            line-height: 1.3;
        }

        /* Keranjang kosong */
        .empty-title {
            color: #556b16;
            font-weight: 800;
            font-size: 20px;
            margin-bottom: 6px;
        }

        .empty-desc {
            color: #8a9f2e;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .btn-luweh {
            display: inline-block;
            background: #ffd62e;
            color: #4f6a12;
            border: 0;
            border-radius: 30px;
            padding: 12px 32px;
            font-weight: 800;
            letter-spacing: .5px;
            text-decoration: none;
            box-shadow: 0 4px 10px rgba(0, 0, 0, .2);
            transition: transform .15s ease;
        }

        .btn-luweh:hover {
            transform: translateY(-2px);
            color: #4f6a12;
        }

        /* HP: kartu makanan dirapatkan */
        @media (max-width: 575px) {
            .order-card {
                padding: 12px 14px;
                gap: 12px;
            }

            .order-img {
                width: 64px;
                height: 64px;
            }

            .order-name {
                font-size: 16px;
            }

            .order-subtotal {
                font-size: 15px;
            }
        }
    </style>
@endpush

@section('content')
    <div class="order-page">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show custom-alert" role="alert">
                <span>{{ session('success') }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($grup->isNotEmpty())
            <div class="order-layout">
                {{-- ===== Kolom kiri: daftar makanan per restoran ===== --}}
                <div>
                    @foreach ($grup as $g)
                        <div class="order-resto">
                            <span class="order-resto-icon">
                                {{-- Ikon toko (solid) --}}
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="#ffd62e" aria-hidden="true">
                                    <path
                                        d="M3 3h18l1.6 5.4A3.2 3.2 0 0 1 17.4 11 3.2 3.2 0 0 1 12 11a3.2 3.2 0 0 1-5.4 0 3.2 3.2 0 0 1-5.2-2.6L3 3z" />
                                    <path
                                        d="M4 13.2V21h6v-5h4v5h6v-7.8a5 5 0 0 1-2.6-.6A5.2 5.2 0 0 1 12 13.4a5.2 5.2 0 0 1-5.4-.8 5 5 0 0 1-2.6.6z" />
                                </svg>
                            </span>
                            {{ $g['nama'] }}
                        </div>

                        <div class="order-items">
                            @foreach ($g['items'] as $item)
                                @php
                                    $makanan = $item->daftarMakanan;
                                    $diBatasStok = $item->kuantitas >= (int) $makanan->stok;
                                @endphp
                                <div class="order-card"
                                     data-id="{{ $makanan->id }}"
                                     data-harga="{{ (float) $makanan->harga }}"
                                     data-stok="{{ (int) $makanan->stok }}">
                                    <img src="{{ asset($makanan->image ?: 'assets/images/food-placeholder.svg') }}"
                                        alt="{{ $makanan->nama_makanan }}" class="order-img"
                                        onerror="this.onerror=null;this.src='{{ asset('assets/images/food-placeholder.svg') }}';">

                                    <div class="order-info">
                                        <h4 class="order-name">{{ $makanan->nama_makanan }}</h4>
                                        <div class="order-price">Rp {{ number_format($makanan->harga, 0, ',', '.') }} /
                                            porsi</div>
                                        <span class="order-stock">Stok tersisa {{ $makanan->stok }}</span>
                                    </div>

                                    <div class="order-right">
                                        <div class="order-subtotal js-item-subtotal">Rp
                                            {{ number_format($makanan->harga * $item->kuantitas, 0, ',', '.') }}</div>

                                        <div class="qty">
                                            <button type="button" class="qty-btn js-order-minus"
                                                aria-label="Kurangi {{ $makanan->nama_makanan }}">&minus;</button>

                                            <span class="qty-num js-order-qty" aria-live="polite">{{ $item->kuantitas }}</span>

                                            <button type="button" class="qty-btn js-order-plus"
                                                aria-label="Tambah {{ $makanan->nama_makanan }}"
                                                @disabled($diBatasStok)
                                                title="{{ $diBatasStok ? 'Sudah mencapai stok' : 'Tambah' }}">+</button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>

                {{-- ===== Kolom kanan: ringkasan, alamat, metode ===== --}}
                <aside class="order-aside">
                    {{-- Ringkasan harga --}}
                    <div class="panel">
                        <div class="panel-title">Ringkasan Pesanan</div>
                        @foreach ($grup as $g)
                            @foreach ($g['items'] as $item)
                                <div class="summary-row js-summary-row" data-id="{{ $item->daftarMakanan->id }}">
                                    <span>{{ $item->daftarMakanan->nama_makanan }} &times; <span class="js-summary-qty">{{ $item->kuantitas }}</span></span>
                                    <span class="js-summary-sub">Rp
                                        {{ number_format($item->daftarMakanan->harga * $item->kuantitas, 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                        @endforeach
                        <div class="summary-row total">
                            <span>Total</span>
                            <span id="jsOrderTotal">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="summary-note">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#8a9f2e" aria-hidden="true"
                                style="flex-shrink:0;margin-top:1px;">
                                <path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z" />
                            </svg>
                            <span>Tanpa ongkos kirim. Kurir LUWEH adalah Food Hero yang dihargai dengan poin.</span>
                        </div>
                    </div>

                    {{-- Alamat pelanggan + edit (disimpan ke tabel users) --}}
                    <div class="panel">
                        <div class="panel-title">Alamat Pengiriman</div>
                        <div class="address-row">
                            <div class="address-icon">
                                {{-- Ikon lokasi (solid) --}}
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="#ffd62e" aria-hidden="true">
                                    <path
                                        d="M12 2a8 8 0 0 0-8 8c0 6 8 12 8 12s8-6 8-12a8 8 0 0 0-8-8zm0 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6z" />
                                </svg>
                            </div>
                            <div class="address-value {{ empty($customer->alamat) ? 'address-empty' : '' }}"
                                id="currentAddressText">
                                {{ $customer->alamat ?: 'Belum ada alamat, isi dulu untuk Delivery' }}
                            </div>
                            <button type="button" class="btn-edit-addr" id="btnToggleEditAddress">Edit</button>
                        </div>

                        <form action="{{ route('order.update-address') }}" method="POST" id="editAddressForm"
                            class="mt-3 d-none">
                            @csrf
                            <x-map-picker
                                label="Pin Lokasi Pengiriman"
                                :lat="$customer->latitude ?? -7.2575"
                                :lng="$customer->longitude ?? 112.7521" />

                            <div class="mb-2">
                                <label class="auth-field-label" for="orderAlamatInput">Lokasi Detail</label>
                                <input type="text" id="orderAlamatInput" name="alamat" class="form-control rounded-3 addr-input"
                                    value="{{ old('alamat', $customer->alamat ?? '') }}"
                                    placeholder="Masukkan alamat lengkap" maxlength="100" required>
                            </div>
                            <div class="d-flex gap-2 justify-content-end">
                                <button type="button" class="btn-addr-cancel" id="btnCancelEditAddress">Batal</button>
                                <button type="submit" class="btn-addr-save">
                                    Simpan Alamat
                                </button>
                            </div>
                        </form>
                    </div>

                    {{-- Pilih metode: Pick-Up / Delivery -> halaman Your Order (Confirm Order) --}}
                    <div class="panel">
                        <div class="panel-title">Pilih Metode</div>
                        <div class="method-grid">
                            <form action="{{ route('order.your-order') }}" method="POST" class="js-method-form">
                                @csrf
                                <input type="hidden" name="metode_pengiriman" value="Pick Up">
                                <div class="js-method-items"></div>
                                <button type="submit" class="method-btn">
                                    <span class="method-icon">
                                        {{-- Ikon toko (solid): ambil sendiri di restoran --}}
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="#556b16"
                                            aria-hidden="true">
                                            <path
                                                d="M3 3h18l1.6 5.4A3.2 3.2 0 0 1 17.4 11 3.2 3.2 0 0 1 12 11a3.2 3.2 0 0 1-5.4 0 3.2 3.2 0 0 1-5.2-2.6L3 3z" />
                                            <path
                                                d="M4 13.2V21h6v-5h4v5h6v-7.8a5 5 0 0 1-2.6-.6A5.2 5.2 0 0 1 12 13.4a5.2 5.2 0 0 1-5.4-.8 5 5 0 0 1-2.6.6z" />
                                        </svg>
                                    </span>
                                    <span class="method-name">Pick-Up</span>
                                    <span class="method-desc">Ambil sendiri di restoran</span>
                                </button>
                            </form>

                            <form action="{{ route('order.your-order') }}" method="POST" class="js-method-form">
                                @csrf
                                <input type="hidden" name="metode_pengiriman" value="Delivery">
                                <div class="js-method-items"></div>
                                <button type="submit" class="method-btn" @disabled(!$deliveryTersedia)
                                    title="{{ $deliveryTersedia ? 'Diantar kurir Food Hero' : 'Jarak restoran lebih dari ' . $batasDelivery . ' km' }}">
                                    <span class="method-icon">
                                        {{-- Ikon mobil boks (solid): diantar kurir --}}
                                        <svg width="26" height="26" viewBox="0 0 24 24" fill="#556b16"
                                            aria-hidden="true">
                                            <path
                                                d="M1 5.5A1.5 1.5 0 0 1 2.5 4h10A1.5 1.5 0 0 1 14 5.5V7h3.3a1.5 1.5 0 0 1 1.2.6l3.2 4.3a1.5 1.5 0 0 1 .3.9V16a1 1 0 0 1-1 1h-1.1a3 3 0 0 0-5.8 0H9.9a3 3 0 0 0-5.8 0H2a1 1 0 0 1-1-1V5.5zM14 9v3h5.2l-2.2-3H14z" />
                                            <circle cx="7" cy="17.5" r="2.2" />
                                            <circle cx="17" cy="17.5" r="2.2" />
                                        </svg>
                                    </span>
                                    <span class="method-name">Delivery</span>
                                    <span class="method-desc">
                                        {{ $deliveryTersedia ? 'Diantar ke alamatmu' : 'Lebih dari ' . $batasDelivery . ' km, hanya Pick-Up' }}
                                    </span>
                                </button>
                            </form>
                        </div>
                    </div>
                </aside>
            </div>
        @else
            <div class="text-center py-5">
                <h5 class="empty-title">Keranjang masih kosong</h5>
                <p class="empty-desc">Pilih makanan dari restoran dulu, lalu tekan Beli.</p>
                <a href="/customer-home" class="btn-luweh">Kembali ke Customer Home</a>
            </div>
        @endif
    </div>
    {{-- Pop up bertema LUWEH: menampilkan pesan dari controller, misalnya "lebih dari 10 km" --}}
    <x-luweh-popup />
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btnToggle = document.getElementById('btnToggleEditAddress');
            const btnCancel = document.getElementById('btnCancelEditAddress');
            const form = document.getElementById('editAddressForm');

            if (btnToggle && form) {
                btnToggle.addEventListener('click', function() {
                    form.classList.toggle('d-none');
                    // Langsung fokus ke kolom alamat saat form dibuka
                    if (!form.classList.contains('d-none')) {
                        form.querySelector('input[name="alamat"]').focus();
                    }
                });
            }
            if (btnCancel && form) {
                btnCancel.addEventListener('click', () => form.classList.add('d-none'));
            }

            // Update kuantitas secara lokal tanpa reload/loading ke server
            const formatRp = (num) => 'Rp ' + Math.round(num).toLocaleString('id-ID');
            const orderCards = document.querySelectorAll('.order-card[data-id]');
            const totalEl = document.getElementById('jsOrderTotal');

            function recalculateAll() {
                let grandTotal = 0;
                let activeCount = 0;

                orderCards.forEach(function (card) {
                    if (card.classList.contains('d-none')) return;
                    const id = card.dataset.id;
                    const harga = parseFloat(card.dataset.harga) || 0;
                    const stok = parseInt(card.dataset.stok, 10) || 0;
                    const qtyEl = card.querySelector('.js-order-qty');
                    const subEl = card.querySelector('.js-item-subtotal');
                    const plusBtn = card.querySelector('.js-order-plus');

                    const qty = parseInt(qtyEl.textContent, 10) || 0;
                    const sub = harga * qty;
                    grandTotal += sub;
                    if (qty > 0) activeCount++;

                    if (subEl) subEl.textContent = formatRp(sub);
                    if (plusBtn) plusBtn.disabled = qty >= stok;

                    const sumRow = document.querySelector(`.js-summary-row[data-id="${id}"]`);
                    if (sumRow) {
                        if (qty <= 0) {
                            sumRow.classList.add('d-none');
                        } else {
                            sumRow.classList.remove('d-none');
                            sumRow.querySelector('.js-summary-qty').textContent = qty;
                            sumRow.querySelector('.js-summary-sub').textContent = formatRp(sub);
                        }
                    }
                });

                if (totalEl) totalEl.textContent = formatRp(grandTotal);

                if (activeCount === 0 && orderCards.length > 0) {
                    window.location.href = @json($kembaliUrl);
                }
            }

            orderCards.forEach(function (card) {
                const stok = parseInt(card.dataset.stok, 10) || 0;
                const qtyEl = card.querySelector('.js-order-qty');
                const btnMinus = card.querySelector('.js-order-minus');
                const btnPlus = card.querySelector('.js-order-plus');

                if (btnPlus) {
                    btnPlus.addEventListener('click', function () {
                        let qty = parseInt(qtyEl.textContent, 10) || 0;
                        if (qty < stok) {
                            qtyEl.textContent = qty + 1;
                            recalculateAll();
                        }
                    });
                }

                if (btnMinus) {
                    btnMinus.addEventListener('click', function () {
                        let qty = parseInt(qtyEl.textContent, 10) || 0;
                        if (qty > 1) {
                            qtyEl.textContent = qty - 1;
                        } else {
                            qtyEl.textContent = 0;
                            card.classList.add('d-none');
                        }
                        recalculateAll();
                    });
                }
            });

            // Saat klik Pick-Up atau Delivery, kirim kuantitas lokal ke /your-order
            document.querySelectorAll('.js-method-form').forEach(function (mForm) {
                mForm.addEventListener('submit', function () {
                    const container = mForm.querySelector('.js-method-items');
                    container.innerHTML = '';
                    orderCards.forEach(function (card) {
                        const id = card.dataset.id;
                        const qty = parseInt(card.querySelector('.js-order-qty').textContent, 10) || 0;
                        if (qty > 0) {
                            const inp = document.createElement('input');
                            inp.type = 'hidden';
                            inp.name = `items[${id}]`;
                            inp.value = qty;
                            container.appendChild(inp);
                        }
                    });
                });
            });
        });
    </script>
@endpush
