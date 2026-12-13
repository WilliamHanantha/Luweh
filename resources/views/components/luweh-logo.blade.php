@props(['size' => 'lg'])

@php
    $isSmall = $size === 'sm';
    $bowlWidth = $isSmall ? 64 : 84;
    $wordWidth = $isSmall ? 132 : 185;
@endphp

<div class="d-flex flex-column align-items-center">
    {{-- Bowl Icon --}}
    <svg width="{{ $bowlWidth }}" height="{{ round($bowlWidth * 0.72) }}" viewBox="0 0 100 72" fill="none" xmlns="http://www.w3.org/2000/svg" class="mb-2" style="filter: drop-shadow(0 3px 6px rgba(0,0,0,0.14));">
        {{-- Food / Veggie Toppings (White outlines/fills) --}}
        <path d="M18 32C15 24 22 15 31 18C34 11 45 9 52 15C58 9 70 11 73 19C82 17 87 26 82 32H18Z" fill="#FFFFFF"/>
        {{-- Veggie & Garnish Details inside Toppings --}}
        <circle cx="34" cy="24" r="5" fill="#7d9b23"/>
        <circle cx="34" cy="24" r="2.2" fill="#FFFFFF"/>
        <path d="M46 19C50 15 56 17 55 23C53 26 46 25 46 19Z" fill="#7d9b23"/>
        <path d="M62 21C66 17 72 20 70 26C67 28 61 26 62 21Z" fill="#7d9b23"/>
        <circle cx="51" cy="27" r="2.5" fill="#ffd629"/>
        <circle cx="72" cy="28" r="2" fill="#ffd629"/>

        {{-- Yellow Bowl --}}
        <path d="M15 32H85C85 52 70 66 50 66C30 66 15 52 15 32Z" fill="#FFD629"/>
        <path d="M17 32H83C83 35 82 37 80 37H20C18 37 17 35 17 32Z" fill="#F2C312"/>

        {{-- "LUWEH" Curved Text inside Bowl --}}
        <text x="50" y="54" text-anchor="middle" fill="#637E18" font-family="Poppins, sans-serif" font-weight="800" font-size="15.5" letter-spacing="0.5">LUWEH</text>
    </svg>

    {{-- Wordmark "LUWEH" --}}
    <div style="font-family: 'Poppins', sans-serif; font-weight: 800; font-size: {{ $isSmall ? '28px' : '38px' }}; line-height: 1; letter-spacing: 0.5px; text-shadow: 0 2px 6px rgba(0,0,0,0.16);">
        <span style="color: #FFFFFF;">LUWE</span><span style="color: #FFD629;">H</span>
    </div>

    {{-- Subtitle --}}
    <p class="auth-brand-subtitle {{ $isSmall ? 'auth-brand-subtitle--sm' : '' }}">
        Arek Luwe Saviour
    </p>
</div>
