<div class="offcanvas offcanvas-end luweh-sidebar" tabindex="-1" id="sidebar">

    <div class="offcanvas-header">
        <img src="{{ asset('assets/images/logo.png') }}" alt="Logo LUWEH" style="height: 36px; width: auto;">

        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>

    <div class="offcanvas-body">
        @php
            $role = auth()->user()->role ?? null;

            $isCourier = in_array($role, ['courrier', 'courier'], true)
                || request()->is('courier*')
                || (View::hasSection('role') && trim(View::yieldContent('role')) === 'courier');

            $isCustomer = $role === 'customer'
                && !request()->is('fnb-owner*')
                && !request()->is('courier*');
        @endphp

        <nav class="luweh-sidebar-nav">

            @if ($isCourier)

                <a href="{{ route('courier.foodhero') }}"
                    class="luweh-sidebar-link {{ request()->routeIs('courier.foodhero') ? 'active' : '' }}">
                    Food Hero
                </a>

                <a href="{{ route('courier.activity') }}"
                    class="luweh-sidebar-link {{ request()->routeIs('courier.activity') ? 'active' : '' }}">
                    Activity
                </a>

                {{-- UC06: statistik kontribusi kurir --}}
                <a href="{{ route('milestone') }}"
                    class="luweh-sidebar-link {{ request()->routeIs('milestone') ? 'active' : '' }}">
                    Milestone
                </a>

                <a href="{{ route('profile') }}" class="luweh-sidebar-link {{ request()->routeIs('profile') ? 'active' : '' }}">
                    Profile
                </a>
            @elseif ($isCustomer)

                <a href="{{ url('/customer-home') }}"
                    class="luweh-sidebar-link {{ request()->is('customer-home') ? 'active' : '' }}">
                    Home
                </a>

                {{-- UC05 & UC08: Aktivitas dan notifikasi pelanggan --}}
                <a href="{{ route('customer.activity') }}"
                    class="luweh-sidebar-link {{ request()->routeIs('customer.activity', 'customer.pengiriman') ? 'active' : '' }}">
                    Activity
                </a>

                {{-- UC06: statistik kontribusi pelanggan --}}
                <a href="{{ route('milestone') }}"
                    class="luweh-sidebar-link {{ request()->routeIs('milestone') ? 'active' : '' }}">
                    Milestone
                </a>

                <a href="{{ route('profile') }}" class="luweh-sidebar-link {{ request()->routeIs('profile') ? 'active' : '' }}">
                    Profile
                </a>
            @else

                <a href="{{ url('/fnb-owner') }}"
                    class="luweh-sidebar-link {{ request()->is('fnb-owner') || request()->is('your-menu') ? 'active' : '' }}">
                    Your Menu
                </a>

                <a href="{{ url('/fnb-owner/order') }}"
                    class="luweh-sidebar-link {{ request()->is('*order*') ? 'active' : '' }}">
                    Order
                </a>

                <a href="{{ route('profile') }}" class="luweh-sidebar-link {{ request()->routeIs('profile') ? 'active' : '' }}">
                    Profile
                </a>

            @endif

        </nav>

        @auth
            <div class="luweh-sidebar-footer">
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="luweh-logout-btn">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        @endauth

    </div>
</div>
