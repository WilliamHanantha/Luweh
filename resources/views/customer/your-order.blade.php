@extends('layouts.app')

@section('title', 'Your Order')

@section('back-url', url('/order-now'))

@section('page-heading', 'Your Order')

@push('styles')
    <style>
        .yo-card {
            background: #f2f5eb;
            border: 1px solid #e1e8d0;
            border-radius: 26px;
            padding: 18px 22px;
            margin-bottom: 18px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.06);
        }

        .yo-label {
            font-size: 13px;
            font-weight: 700;
            color: #8a9f2e;
            margin-bottom: 4px;
        }

        .yo-address {
            font-size: 20px;
            font-weight: 800;
            color: #4f6a12;
            line-height: 1.3;
            margin-bottom: 10px;
        }

        .yo-eta-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12.5px;
            color: #8a9f2e;
            font-weight: 500;
        }

        .yo-price-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 15px;
            font-weight: 600;
            color: #8a9f2e;
            margin-bottom: 8px;
        }

        .yo-price-row.total {
            font-size: 16px;
            font-weight: 800;
            color: #4f6a12;
            margin-bottom: 0;
        }

        .yo-payment-title {
            font-size: 15px;
            font-weight: 700;
            color: #8a9f2e;
            margin-bottom: 14px;
        }

        .yo-payment-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .yo-payment-btn {
            width: 100%;
            height: 50px;
            background: #ffffff;
            border: 1.5px solid #e5ead8;
            border-radius: 999px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            transition: all 0.18s ease;
        }

        .yo-payment-btn:hover {
            border-color: #8a9f2e;
        }

        .yo-payment-btn.selected {
            border: 2px solid #4f6a12;
            background-color: #f8fbef;
            box-shadow: 0 4px 10px rgba(79, 106, 18, 0.15);
        }

        .yo-confirm-wrap {
            text-align: center;
            margin: 26px 0 36px;
        }

        .btn-confirm-order {
            width: 240px;
            background: #4f6a12;
            color: #ffffff;
            border: 0;
            border-radius: 999px;
            padding: 12px 0;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(79, 106, 18, 0.28);
            transition: transform 0.15s ease, background-color 0.15s ease;
        }

        .btn-confirm-order:hover {
            background: #40570d;
            transform: translateY(-1px);
        }
    </style>
@endpush

@section('content')
    {{-- Card 1: Alamat sesuai metode pengiriman (Pick Up -> Alamat Resto, Delivery -> Alamat Customer) --}}
    <div class="yo-card">
        @if ($method === 'Pick Up')
            <div class="yo-label">Pick Up Address ({{ $fnbOwner->nama_resto ?? 'Restaurant' }})</div>
            <div class="yo-address">{{ $fnbOwner->alamat_resto ?? '-' }}</div>
            <div class="yo-eta-row">
                <span>Estimated Time Ready</span>
                <span>15 minutes</span>
            </div>
        @else
            <div class="yo-label">Delivery Address</div>
            <div class="yo-address">{{ $customer->alamat ?? '-' }}</div>
            <div class="yo-eta-row">
                <span>Estimated Time Arrived</span>
                <span>30 minutes</span>
            </div>
        @endif
    </div>

    {{-- Card 2: Price, Shipping, Total Price --}}
    <div class="yo-card">
        <div class="yo-price-row">
            <span>Price</span>
            <span>{{ number_format($price, 0, ',', '.') }}</span>
        </div>

        <div class="yo-price-row">
            <span>Shipping</span>
            <span>{{ number_format($shipping, 0, ',', '.') }}</span>
        </div>

        <div class="yo-price-row total">
            <span>Total Price</span>
            <span>{{ number_format($totalPrice, 0, ',', '.') }}</span>
        </div>
    </div>

    {{-- Card 3: Payment Method (Demo) --}}
    <div class="yo-card">
        <div class="yo-payment-title">Payment Method</div>

        <div class="yo-payment-list" id="paymentList">
            <button type="button" class="yo-payment-btn selected" data-method="gopay">
                <span style="display:inline-flex;align-items:center;justify-content:center;width:22px;height:22px;border-radius:50%;background:#00aed6;color:#fff;font-size:12px;">G</span>
                <span style="color:#111;">gopay</span>
            </button>

            <button type="button" class="yo-payment-btn" data-method="ovo">
                <span style="display:inline-flex;align-items:center;justify-content:center;width:22px;height:22px;border-radius:50%;background:#4c3494;color:#fff;font-size:12px;">O</span>
                <span style="color:#4c3494;">ovo</span>
            </button>

            <button type="button" class="yo-payment-btn" data-method="shopeepay">
                <span style="display:inline-flex;align-items:center;justify-content:center;width:22px;height:22px;border-radius:6px;background:#ee4d2d;color:#fff;font-size:12px;">S</span>
                <span style="color:#ee4d2d;">Pay</span>
            </button>
        </div>
    </div>

    {{-- Confirm Order -> Simpan ke tabel pesanans (status: new) & item_pesanans --}}
    <form action="{{ route('order.confirm') }}" method="POST" class="yo-confirm-wrap">
        @csrf
        <button type="submit" class="btn-confirm-order">
            Confirm Order
        </button>
    </form>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const buttons = document.querySelectorAll('.yo-payment-btn');
            buttons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    buttons.forEach(b => b.classList.remove('selected'));
                    btn.classList.add('selected');
                });
            });
        });
    </script>
@endpush
