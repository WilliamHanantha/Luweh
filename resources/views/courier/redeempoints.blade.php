
@extends('layouts.app')

@section('title', 'Redeem Points')
@section('role', 'courier')
@section('page-heading', 'Your Milestone')

@section('content')

@php
    $totalPoints = (int) ($kontribusi->total_point ?? 0);
@endphp

<div class="redeem-container">

    {{-- SUCCESS MESSAGE --}}
    @if (session('success'))
        <div class="redeem-success">
            <span>✓</span>
            {{ session('success') }}
        </div>
    @endif

    {{-- CONTRIBUTION ALERT --}}
    @if ($totalPoints <= 0)
        <div class="contribution-alert">

            <div class="alert-icon">!</div>

            <div class="alert-content">
                <h5>Belum ada kontribusi</h5>
                <p>
                    Antarkan pesanan sebagai Food Hero untuk mulai
                    mengumpulkan poin dan menyelamatkan makanan.
                </p>
            </div>

        </div>
    @endif

    {{-- YOUR POINTS (NO CARD / NO BUTTON) --}}
    <div class="points-summary">

        <h4>Your Points</h4>

        <p>
            Tukarkan poinmu dengan makanan dari seller mitra LUWEH.
        </p>

        <div class="points-total">
            <strong>{{ number_format($totalPoints) }}</strong>
            <span>Points</span>
        </div>

    </div>


    {{-- AVAILABLE FOOD --}}
    <div id="available-food" class="food-section">

        <div class="section-heading">
            <h4>Food Available Today</h4>

            <p>
                Exchange your contribution points for available food
                posted by our food sellers today.
            </p>
        </div>

        <div class="row g-4">

            @forelse ($makanans as $makanan)

                @php
                    $imagePath = $makanan->gambar ?: $makanan->image;

                    $imageUrl = $imagePath
                        ? (
                            preg_match('/^https?:\/\//i', $imagePath)
                                ? $imagePath
                                : asset(ltrim($imagePath, '/'))
                        )
                        : null;

                    $pointsRequired = (int) $makanan->poin_dibutuhkan;

                    $canRedeem =
                        $totalPoints >= $pointsRequired
                        && $makanan->stok > 0
                        && $makanan->status;
                @endphp

                <div class="col-12 col-md-6 col-xl-4">

                    <div class="reward-card">

                        {{-- FOOD IMAGE --}}
                        @if ($imageUrl)

                            <img
                                src="{{ $imageUrl }}"
                                alt="{{ $makanan->nama_makanan }}"
                                class="reward-image"
                            >

                        @else

                            <div class="reward-image-placeholder">
                                <span>🍱</span>
                                <small>No Food Image</small>
                            </div>

                        @endif

                        {{-- FOOD DETAILS --}}
                        <div class="reward-content">

                            <h5>{{ $makanan->nama_makanan }}</h5>

                            <p class="partner-name">
                                Seller:
                                {{ $makanan->penjual->name ?? 'LUWEH Seller' }}
                            </p>

                            <p class="reward-description">
                                {{ $makanan->deskripsi ?: 'Fresh food available from our food seller.' }}
                            </p>

                            <div class="reward-info">
                                <span>Original Price</span>
                                <strong>
                                    Rp{{ number_format($makanan->harga, 0, ',', '.') }}
                                </strong>
                            </div>

                            <div class="reward-info">
                                <span>Points Required</span>
                                <strong>
                                    {{ number_format($pointsRequired) }} Points
                                </strong>
                            </div>

                            <div class="reward-info">
                                <span>Available Stock</span>
                                <strong>{{ $makanan->stok }}</strong>
                            </div>

                            {{-- REDEEM FOOD BUTTON --}}
                            <div class="redeem-action">

                                @if ($canRedeem)

                                    <a
                                        href="{{ route('courier.redeem.confirm', [
                                            'id' => $makanan->id,
                                            'type' => 'food'
                                        ]) }}"
                                        class="btn-food-redeem"
                                    >
                                        Redeem Food <span>→</span>
                                    </a>

                                @else

                                    <button
                                        type="button"
                                        class="btn-food-disabled"
                                        disabled
                                    >
                                        Redeem Food
                                    </button>

                                    <small class="redeem-warning">

                                        @if ($makanan->stok <= 0)
                                            Out of stock.
                                        @elseif (!$makanan->status)
                                            Food is unavailable.
                                        @else
                                            Insufficient contribution points.
                                        @endif

                                    </small>

                                @endif

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="empty-food">
                        <div class="empty-food-icon">🍃</div>

                        <h5>No Food Available Today</h5>

                        <p>
                            There is currently no food available
                            for redemption. Please check again later.
                        </p>
                    </div>

                </div>

            @endforelse

        </div>

    </div>

</div>

@endsection


@push('styles')

<style>

/* =====================================
   MAIN CONTAINER
===================================== */

.redeem-container {
    width: 100%;
    padding: 5px 0 40px;
    color: #35451b;
}

.redeem-container * {
    box-sizing: border-box;
}


/* =====================================
   SUCCESS MESSAGE
===================================== */

.redeem-success {
    display: flex;
    align-items: center;
    gap: 12px;

    padding: 15px 20px;
    margin-bottom: 22px;

    background: #e9f5e7;
    color: #376a32;

    border: 1px solid #d3e9d0;
    border-radius: 15px;

    font-weight: 600;
}

.redeem-success span {
    font-size: 20px;
}


/* =====================================
   CONTRIBUTION ALERT
===================================== */

.contribution-alert {
    display: flex;
    align-items: flex-start;
    gap: 16px;

    padding: 20px 22px;
    margin-bottom: 25px;

    background: #fff7d9;
    border: 1px solid #f2e4a6;
    border-radius: 23px;
}

.alert-icon {
    display: flex;
    align-items: center;
    justify-content: center;

    flex-shrink: 0;

    width: 25px;
    height: 25px;

    border-radius: 50%;
    background: #a77a09;
    color: white;

    font-weight: 800;
    font-size: 16px;
}

.alert-content h5 {
    margin: 0 0 7px;

    font-size: 17px;
    font-weight: 800;

    color: #566b20;
}

.alert-content p {
    margin: 0;

    color: #827849;
    font-size: 14px;
    line-height: 1.8;
}


/* =====================================
   YOUR POINTS
   NO CARD / NO BACKGROUND
===================================== */

.points-summary {
    background: transparent;
    border: none;
    box-shadow: none;

    padding: 10px 0 25px;
    margin-bottom: 25px;
}

.points-summary h4 {
    color: #526d13;

    font-size: 20px;
    font-weight: 800;

    margin-bottom: 5px;
}

.points-summary p {
    color: #75805c;

    font-size: 14px;
    line-height: 1.6;

    margin-bottom: 12px;
}

.points-total {
    display: flex;
    align-items: baseline;
    flex-wrap: wrap;
    gap: 10px;
}

.points-total strong {
    font-size: 54px;
    line-height: 1;

    font-weight: 900;
    color: #526d13;
}

.points-total span {
    font-size: 21px;
    font-weight: 800;
    color: #879c43;
}


/* =====================================
   FOOD SECTION
===================================== */

.food-section {
    scroll-margin-top: 25px;
}

.section-heading {
    margin-bottom: 22px;
}

.section-heading h4 {
    margin: 0 0 8px;

    font-size: 22px;
    font-weight: 800;

    color: #435a19;
}

.section-heading p {
    margin: 0;

    color: #818181;
    font-size: 14px;
    line-height: 1.7;
}


/* =====================================
   FOOD CARDS
===================================== */

.reward-card {
    height: 100%;
    overflow: hidden;

    background: white;

    border: 1px solid #e8eadf;
    border-radius: 19px;

    box-shadow: 0 3px 12px rgba(0, 0, 0, 0.045);

    transition: transform 0.2s ease,
                box-shadow 0.2s ease;
}

.reward-card:hover {
    transform: translateY(-3px);

    box-shadow: 0 7px 18px rgba(0, 0, 0, 0.08);
}

.reward-image,
.reward-image-placeholder {
    display: block;

    width: 100%;
    height: 195px;

    object-fit: cover;
}

.reward-image-placeholder {
    display: flex;
    flex-direction: column;

    align-items: center;
    justify-content: center;

    gap: 8px;

    background: #f1f3e9;
    color: #849064;
}

.reward-image-placeholder span {
    font-size: 35px;
}

.reward-content {
    display: flex;
    flex-direction: column;

    padding: 20px;

    height: calc(100% - 195px);
}

.reward-content h5 {
    margin: 0 0 8px;

    color: #465b1d;
    font-size: 18px;
    font-weight: 800;
}

.partner-name {
    margin-bottom: 10px;

    font-size: 13px;
    color: #888;
}

.partner-name {
    color: #888;
}

.reward-description {
    min-height: 38px;

    margin-bottom: 15px;

    font-size: 13px;
    line-height: 1.6;

    color: #858585;
}


/* =====================================
   FOOD INFORMATION
===================================== */

.reward-info {
    display: flex;
    justify-content: space-between;
    align-items: center;

    gap: 12px;

    padding: 10px 0;

    border-bottom: 1px solid #eeeeea;

    font-size: 13px;
}

.reward-info span {
    color: #858585;
}

.reward-info strong {
    color: #58751d;
    font-weight: 800;
    text-align: right;
}


/* =====================================
   REDEEM FOOD BUTTON
===================================== */

.redeem-action {
    display: flex;
    flex-direction: column;
    align-items: flex-start;

    gap: 8px;

    margin-top: auto;
    padding-top: 18px;
}

.btn-food-redeem,
.btn-food-disabled {
    display: inline-flex;
    justify-content: center;
    align-items: center;

    gap: 12px;

    width: fit-content;
    max-width: 100%;

    padding: 12px 24px;

    border: none;
    border-radius: 30px;

    font-size: 14px;
    font-weight: 800;

    text-decoration: none !important;

    transition: all 0.2s ease;
}

.btn-food-redeem {
    background: #58751d;
    color: white !important;
}

.btn-food-redeem:hover {
    background: #405a12;
    color: white !important;

    transform: translateY(-2px);
}

.btn-food-disabled {
    background: #dedede;
    color: #888;

    cursor: not-allowed;
}

.redeem-warning {
    color: #c45b4c;
    font-size: 12px;
}


/* =====================================
   EMPTY FOOD STATE
===================================== */

.empty-food {
    padding: 45px 20px;

    text-align: center;

    background: #f7f8f2;

    border: 1px dashed #d9dfc9;
    border-radius: 20px;
}

.empty-food-icon {
    margin-bottom: 12px;
    font-size: 40px;
}

.empty-food h5 {
    font-weight: 800;
    color: #526d13;
}

.empty-food p {
    margin: 0;

    color: #858585;
    font-size: 14px;
}


/* =====================================
   TABLET RESPONSIVE
===================================== */

@media (max-width: 768px) {

    .redeem-container {
        padding-bottom: 25px;
    }

    .points-total strong {
        font-size: 48px;
    }

    .points-total span {
        font-size: 19px;
    }

    .reward-image,
    .reward-image-placeholder {
        height: 180px;
    }

    .reward-content {
        height: calc(100% - 180px);
    }

}


/* =====================================
   MOBILE RESPONSIVE
===================================== */

@media (max-width: 576px) {

    .contribution-alert {
        padding: 17px;
        border-radius: 18px;
    }

    .alert-content h5 {
        font-size: 15px;
    }

    .alert-content p {
        font-size: 13px;
    }

    .points-summary {
        padding: 5px 0 20px;
        margin-bottom: 20px;
    }

    .points-summary h4 {
        font-size: 18px;
    }

    .points-summary p {
        font-size: 13px;
    }

    .points-total strong {
        font-size: 43px;
    }

    .points-total span {
        font-size: 17px;
    }

    .section-heading h4 {
        font-size: 19px;
    }

    .reward-content {
        padding: 17px;
    }

    /* Full width button on mobile */
    .btn-food-redeem,
    .btn-food-disabled {
        width: 100%;
    }

}

</style>

@endpush
