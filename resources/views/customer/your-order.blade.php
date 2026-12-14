@extends('layouts.app')

@section('title', 'Confirm Order')

@section('back-url', url('/order-now'))

@section('page-subtitle', $fnbOwner->nama_resto ?? 'Restaurant')

@section('page-heading', 'Confirm Order')

@push('styles')
    <style>
        /* ===== Tata letak: HP 1 kolom, laptop 2 kolom (detail | pembayaran) ===== */
        .yo-layout { display: grid; grid-template-columns: 1fr; gap: 24px; align-items: start; }
        @media (min-width: 992px) {
            .yo-layout { grid-template-columns: minmax(0, 1fr) 400px; gap: 32px; }
            .yo-aside { position: sticky; top: 24px; }
        }

        .panel { background: #fff; border: 1px solid #dfe5c8; border-radius: 24px; padding: 18px 20px; margin-bottom: 16px; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
        .panel-title { font-size: 15px; font-weight: 800; color: #556b16; margin-bottom: 12px; }

        /* Metode + estimasi */
        .method-chip { display: inline-flex; align-items: center; gap: 8px; background: #556b16; color: #fff; border-radius: 30px; padding: 6px 14px 6px 6px; font-weight: 800; font-size: 14px; }
        .method-chip-icon { width: 30px; height: 30px; border-radius: 50%; background: #ffd62e; display: inline-flex; align-items: center; justify-content: center; }
        .eta { display: flex; align-items: center; gap: 12px; background: #f4f7e8; border-radius: 16px; padding: 12px 14px; margin-top: 14px; }
        .eta-value { font-size: 22px; font-weight: 800; color: #4f6a12; line-height: 1; }
        .eta-label { font-size: 12px; color: #6b7a3a; }

        /* Alamat */
        .address-row { display: flex; align-items: flex-start; gap: 12px; }
        .address-icon { width: 38px; height: 38px; flex-shrink: 0; border-radius: 50%; background: #556b16; display: flex; align-items: center; justify-content: center; }
        .address-label { font-size: 12px; font-weight: 700; color: #8a9f2e; }
        .address-value { font-size: 16px; font-weight: 800; color: #4f6a12; line-height: 1.35; word-break: break-word; }
        .address-empty { color: #b0892b; }
        .btn-edit-addr { background: #fff; border: 1.5px solid #8a9f2e; color: #556b16; border-radius: 20px; padding: 4px 14px; font-size: 12px; font-weight: 700; cursor: pointer; flex-shrink: 0; margin-left: auto; }
        .btn-edit-addr:hover { background: #8a9f2e; color: #fff; }
        .addr-input:focus { border-color: #8a9f2e; box-shadow: 0 0 0 3px rgba(138, 159, 46, .25); }
        .btn-addr-save { background: #556b16; color: #fff; border: 0; border-radius: 20px; padding: 6px 18px; font-size: 13px; font-weight: 700; cursor: pointer; }
        .btn-addr-save:hover { background: #465910; }
        .btn-addr-cancel { background: #fff; color: #556b16; border: 1.5px solid #c9d49a; border-radius: 20px; padding: 6px 18px; font-size: 13px; font-weight: 700; cursor: pointer; }
        .btn-addr-cancel:hover { border-color: #8a9f2e; background: #f4f7e8; }
        .warn-box { display: flex; gap: 8px; align-items: flex-start; font-size: 13px; font-weight: 600; color: #8a5a00; background: #fff6d6; border: 1px solid #ffe08a; border-radius: 12px; padding: 10px 12px; margin-top: 12px; }

        /* Daftar makanan */
        .yo-item { display: flex; align-items: center; gap: 14px; padding: 10px 0; border-bottom: 1px dashed #dfe5c8; }
        .yo-item:last-child { border-bottom: 0; padding-bottom: 0; }
        .yo-item-img { width: 56px; height: 56px; flex-shrink: 0; border-radius: 50%; object-fit: cover; background: #6b8a1f; border: 2px solid #fff; box-shadow: 0 2px 6px rgba(0,0,0,.15); }
        .yo-item-info { flex: 1; min-width: 0; }
        .yo-item-name { font-weight: 800; color: #4f6a12; font-size: 15px; }
        .yo-item-qty { font-size: 13px; color: #6b7a3a; }
        .yo-item-sub { font-weight: 800; color: #4f6a12; white-space: nowrap; }

        /* Rincian harga */
        .summary-row { display: flex; justify-content: space-between; gap: 12px; font-size: 14px; color: #556b16; margin-bottom: 8px; }
        .summary-row.total { font-size: 18px; font-weight: 800; color: #4f6a12; margin: 12px 0 0; padding-top: 12px; border-top: 1.5px dashed #c9d49a; }
        .summary-free { font-weight: 700; color: #6b8a1f; }

        /* Pembayaran QRIS */
        .qris-card { display: flex; align-items: center; gap: 12px; border: 2px solid #556b16; background: #f8fbef; border-radius: 18px; padding: 12px 14px; }
        .qris-badge { width: 44px; height: 44px; flex-shrink: 0; border-radius: 12px; background: #556b16; display: flex; align-items: center; justify-content: center; }
        .qris-name { font-weight: 800; color: #4f6a12; }
        .qris-desc { font-size: 12px; color: #6b7a3a; }
        .qris-check { margin-left: auto; width: 22px; height: 22px; border-radius: 50%; background: #556b16; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }

        /* Tombol Confirm Order */
        .btn-confirm-order { width: 100%; background: #ffd62e; color: #4f6a12; border: 0; border-radius: 30px; padding: 14px 0; font-size: 16px; font-weight: 800; letter-spacing: .5px; cursor: pointer; box-shadow: 0 4px 10px rgba(0,0,0,.2); transition: transform .15s ease, box-shadow .15s ease; }
        .btn-confirm-order:hover { transform: translateY(-2px); box-shadow: 0 6px 14px rgba(0,0,0,.25); }
        .confirm-note { font-size: 12px; color: #8a9f2e; text-align: center; margin-top: 10px; }
    </style>
@endpush

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show custom-alert" role="alert">
            <span>{{ session('success') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @php
        $isDelivery = $method === 'Delivery';
        $alamatKosong = $isDelivery && blank($customer->alamat);
    @endphp

    <div class="yo-layout">
        {{-- ===== Kolom kiri: metode, alamat, estimasi, daftar makanan ===== --}}
        <div>
            <div class="panel">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <div class="panel-title mb-0">{{ $isDelivery ? 'Alamat Pengiriman' : 'Alamat Pengambilan' }}</div>
                    <span class="method-chip">
                        <span class="method-chip-icon">
                            @if ($isDelivery)
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="#556b16" aria-hidden="true">
                                    <path d="M1 5.5A1.5 1.5 0 0 1 2.5 4h10A1.5 1.5 0 0 1 14 5.5V7h3.3a1.5 1.5 0 0 1 1.2.6l3.2 4.3a1.5 1.5 0 0 1 .3.9V16a1 1 0 0 1-1 1h-1.1a3 3 0 0 0-5.8 0H9.9a3 3 0 0 0-5.8 0H2a1 1 0 0 1-1-1V5.5zM14 9v3h5.2l-2.2-3H14z"/>
                                    <circle cx="7" cy="17.5" r="2.2"/><circle cx="17" cy="17.5" r="2.2"/>
                                </svg>
                            @else
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="#556b16" aria-hidden="true">
                                    <path d="M3 3h18l1.6 5.4A3.2 3.2 0 0 1 17.4 11 3.2 3.2 0 0 1 12 11a3.2 3.2 0 0 1-5.4 0 3.2 3.2 0 0 1-5.2-2.6L3 3z"/>
                                    <path d="M4 13.2V21h6v-5h4v5h6v-7.8a5 5 0 0 1-2.6-.6A5.2 5.2 0 0 1 12 13.4a5.2 5.2 0 0 1-5.4-.8 5 5 0 0 1-2.6.6z"/>
                                </svg>
                            @endif
                        </span>
                        {{ $isDelivery ? 'Delivery' : 'Pick-Up' }}
                    </span>
                </div>

                <div class="address-row">
                    <div class="address-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="#ffd62e" aria-hidden="true">
                            <path d="M12 2a8 8 0 0 0-8 8c0 6 8 12 8 12s8-6 8-12a8 8 0 0 0-8-8zm0 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/>
                        </svg>
                    </div>
                    <div class="flex-grow-1" style="min-width:0;">
                        @if ($isDelivery)
                            <div class="address-label">Diantar ke</div>
                            <div class="address-value {{ $alamatKosong ? 'address-empty' : '' }}">
                                {{ $alamatKosong ? 'Alamat belum diisi' : $customer->alamat }}
                            </div>
                        @else
                            <div class="address-label">Ambil di {{ $fnbOwner->nama_resto ?? 'restoran' }}</div>
                            <div class="address-value">{{ $fnbOwner->alamat_resto ?? '-' }}</div>
                        @endif
                    </div>
                    @if ($isDelivery)
                        <button type="button" class="btn-edit-addr" id="btnToggleEditAddress">
                            {{ $alamatKosong ? 'Isi' : 'Edit' }}
                        </button>
                    @endif
                </div>

                {{-- UC03: pelanggan memperbarui alamat pengiriman langsung di halaman ini --}}
                @if ($isDelivery)
                    <form action="{{ route('order.update-address') }}" method="POST" id="editAddressForm"
                          class="mt-3 {{ $alamatKosong ? '' : 'd-none' }}">
                        @csrf
                        <x-map-picker
                            label="Pin Lokasi Pengiriman"
                            :lat="$customer->latitude ?? -7.2575"
                            :lng="$customer->longitude ?? 112.7521" />

                        <div class="mb-2">
                            <label class="auth-field-label" for="yourOrderAlamatInput">Lokasi Detail</label>
                            <input type="text" id="yourOrderAlamatInput" name="alamat" class="form-control rounded-3 addr-input"
                                   value="{{ old('alamat', $customer->alamat ?? '') }}"
                                   placeholder="Masukkan alamat lengkap" maxlength="100" required>
                        </div>
                        <div class="d-flex gap-2 justify-content-end">
                            @unless ($alamatKosong)
                                <button type="button" class="btn-addr-cancel" id="btnCancelEditAddress">Batal</button>
                            @endunless
                            <button type="submit" class="btn-addr-save">Simpan Alamat</button>
                        </div>
                    </form>

                    @if ($alamatKosong)
                        <div class="warn-box">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#b07800" aria-hidden="true" style="flex-shrink:0;margin-top:1px;">
                                <path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                            </svg>
                            <span>Isi alamat pengiriman dulu sebelum menekan Confirm Order.</span>
                        </div>
                    @endif
                @endif

                {{-- Estimasi waktu dihitung dari jarak restoran --}}
                <div class="eta">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="#556b16" aria-hidden="true">
                        <path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm1 10.4 3.6 2.1-1 1.7L11 13.5V7h2v5.4z"/>
                    </svg>
                    <div>
                        <div class="eta-value">± {{ $estimasiMenit }} menit</div>
                        <div class="eta-label">
                            {{ $isDelivery ? 'Estimasi makanan sampai' : 'Estimasi makanan siap diambil' }}
                            @if ($isDelivery && $calculatedDistance !== null)
                                &middot; {{ number_format($calculatedDistance, 1) }} km
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Detail pesanan --}}
            <div class="panel">
                <div class="panel-title">Detail Pesanan</div>
                @foreach ($items as $item)
                    <div class="yo-item">
                        <img src="{{ asset($item->makanan->image ?: 'assets/images/food-placeholder.svg') }}"
                             alt="{{ $item->makanan->nama_makanan }}" class="yo-item-img"
                             onerror="this.onerror=null;this.src='{{ asset('assets/images/food-placeholder.svg') }}';">
                        <div class="yo-item-info">
                            <div class="yo-item-name">{{ $item->makanan->nama_makanan }}</div>
                            <div class="yo-item-qty">{{ $item->kuantitas }} &times; Rp {{ number_format($item->makanan->harga, 0, ',', '.') }}</div>
                        </div>
                        <div class="yo-item-sub">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- ===== Kolom kanan: rincian harga, pembayaran, Confirm Order ===== --}}
        <aside class="yo-aside">
            <div class="panel">
                <div class="panel-title">Rincian Harga</div>
                <div class="summary-row">
                    <span>Harga makanan</span>
                    <span>Rp {{ number_format($price, 0, ',', '.') }}</span>
                </div>
                <div class="summary-row">
                    <span>Ongkos kirim</span>
                    <span class="summary-free">Gratis</span>
                </div>
                <div class="summary-row total">
                    <span>Total</span>
                    <span>Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="panel">
                <div class="panel-title">Metode Pembayaran</div>
                <div class="qris-card">
                    <div class="qris-badge">
                        {{-- Ikon QR (solid) --}}
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="#ffd62e" aria-hidden="true">
                            <path d="M3 3h8v8H3V3zm2 2v4h4V5H5zm8-2h8v8h-8V3zm2 2v4h4V5h-4zM3 13h8v8H3v-8zm2 2v4h4v-4H5zm8-2h2v2h-2v-2zm2 2h2v2h-2v-2zm2-2h2v2h-2v-2zm2 2h2v2h-2v-2zm-6 2h2v2h-2v-2zm2 2h2v2h-2v-2zm2-2h2v2h-2v-2zm2 2h2v2h-2v-2z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="qris-name">QRIS</div>
                        <div class="qris-desc">Bayar lewat e-wallet atau m-banking apa pun</div>
                    </div>
                    <span class="qris-check" aria-label="Dipilih">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    </span>
                </div>
            </div>

            {{-- Confirm Order -> simpan ke tabel pesanans (status: new) & item_pesanans --}}
            <form action="{{ route('order.confirm') }}" method="POST">
                @csrf
                <button type="submit" class="btn-confirm-order">Confirm Order</button>
                <div class="confirm-note">Total yang dibayar: Rp {{ number_format($totalPrice, 0, ',', '.') }}</div>
            </form>
        </aside>
    </div>

    {{-- Pop up bertema LUWEH: misalnya "Isi alamat pengiriman terlebih dahulu." --}}
    <x-luweh-popup />
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btnToggle = document.getElementById('btnToggleEditAddress');
            const btnCancel = document.getElementById('btnCancelEditAddress');
            const form = document.getElementById('editAddressForm');

            if (btnToggle && form) {
                btnToggle.addEventListener('click', function () {
                    form.classList.toggle('d-none');
                    if (!form.classList.contains('d-none')) {
                        form.querySelector('input[name="alamat"]').focus();
                    }
                });
            }
            if (btnCancel && form) {
                btnCancel.addEventListener('click', () => form.classList.add('d-none'));
            }
        });
    </script>
@endpush
