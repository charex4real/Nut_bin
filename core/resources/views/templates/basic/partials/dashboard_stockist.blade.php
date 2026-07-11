<div class="dash-overlay" id="dashOverlay"></div>

<div class="dash-layout">

    {{-- ═══════════════════════════════ SIDEBAR ═══════════════════════════════ --}}
    <aside class="dash-sidebar" id="dashSidebar">

        {{-- Sidebar header --}}
        <div class="sidebar-header">
            <a href="{{ route('home') }}" class="sidebar-brand">
                <img src="{{ siteLogo('light') }}" alt="{{ gs('site_name') }}" class="sidebar-logo">
            </a>
            <button class="sidebar-close" id="sidebarClose" aria-label="Close sidebar">
                <i class="las la-times"></i>
            </button>
        </div>

        {{-- User profile strip --}}
        <div class="sidebar-profile">
            <div class="sidebar-profile-avatar">
                <img src="{{ getImage('assets/images/user/profile/' . auth()->user()->image, '80x80', true) }}"
                     alt="{{ auth()->user()->fullname }}">
                <span class="sidebar-profile-status"></span>
            </div>
            <div class="sidebar-profile-info">
                <p class="sidebar-profile-name">{{ auth()->user()->fullname }}</p>
                <span class="sidebar-profile-badge">Stockist</span>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="sidebar-nav" id="sidebarNav">

            {{-- Dashboard --}}
            <ul class="sidebar-menu">
                <li class="sidebar-item">
                    <a href="{{ route('user.stockist.dashboard') }}" class="sidebar-link {{ menuActive('user.stockist.dashboard') }}">
                        <span class="sidebar-icon"><i class="las la-warehouse"></i></span>
                        <span class="sidebar-label">Stockist Dashboard</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('user.home') }}" class="sidebar-link {{ menuActive('user.home') }}">
                        <span class="sidebar-icon"><i class="las la-home"></i></span>
                        <span class="sidebar-label">User Dashboard</span>
                    </a>
                </li>
            </ul>

            {{-- Stockist section --}}
            <div class="sidebar-section-label">Stockist</div>
            <ul class="sidebar-menu">

                <li class="sidebar-item">
                    <a href="{{ route('user.stockist.profile') }}" class="sidebar-link {{ menuActive('user.stockist.profile') }}">
                        <span class="sidebar-icon"><i class="las la-id-card"></i></span>
                        <span class="sidebar-label">Profile</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('user.stockist.history') }}" class="sidebar-link {{ menuActive('user.stockist.history') }}">
                        <span class="sidebar-icon"><i class="las la-history"></i></span>
                        <span class="sidebar-label">Redemption History</span>
                    </a>
                </li>

                <li class="sidebar-item sidebar-has-children">
                    <a href="#inventory-collapse"
                       class="sidebar-link sidebar-link-toggle {{ menuActive(['user.stockist.inventory*']) }}"
                       data-bs-toggle="collapse" role="button"
                       aria-expanded="{{ request()->routeIs('user.stockist.inventory*') ? 'true' : 'false' }}">
                        <span class="sidebar-icon"><i class="las la-boxes"></i></span>
                        <span class="sidebar-label">Inventory</span>
                        <i class="las la-angle-right sidebar-arrow"></i>
                    </a>
                    <div class="collapse sidebar-submenu {{ request()->routeIs('user.stockist.inventory*') ? 'show' : '' }}"
                         id="inventory-collapse">
                        <ul class="sidebar-sub">
                            <li>
                                <a href="{{ route('user.stockist.inventory.dashboard') }}"
                                   class="{{ menuActive('user.stockist.inventory.dashboard') }}">
                                    <i class="las la-tachometer-alt"></i> Dashboard
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('user.stockist.inventory.catalog') }}"
                                   class="{{ menuActive('user.stockist.inventory.catalog') }}">
                                    <i class="las la-tag"></i> Product Catalog
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('user.stockist.inventory.orders') }}"
                                   class="{{ menuActive('user.stockist.inventory.orders') }}">
                                    <i class="las la-receipt"></i> Order History
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

            </ul>

            {{-- Re-Purchase section --}}
            <div class="sidebar-section-label">Re-Purchase</div>
            <ul class="sidebar-menu">

                <li class="sidebar-item sidebar-has-children">
                    <a href="#repurchase-collapse"
                       class="sidebar-link sidebar-link-toggle {{ menuActive(['user.products', 'user.orders*']) }}"
                       data-bs-toggle="collapse" role="button"
                       aria-expanded="{{ request()->routeIs('user.products') || request()->routeIs('user.orders*') ? 'true' : 'false' }}">
                        <span class="sidebar-icon"><i class="las la-box-open"></i></span>
                        <span class="sidebar-label">Products</span>
                        <i class="las la-angle-right sidebar-arrow"></i>
                    </a>
                    <div class="collapse sidebar-submenu {{ request()->routeIs('user.products') || request()->routeIs('user.orders*') ? 'show' : '' }}"
                         id="repurchase-collapse">
                        <ul class="sidebar-sub">
                            <li>
                                <a href="{{ route('user.products') }}" class="{{ menuActive('user.products') }}">
                                    <i class="las la-tag"></i> Products
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('user.orders.index') }}" class="{{ menuActive('user.orders.index') }}">
                                    <i class="las la-receipt"></i> Orders
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

            </ul>

            {{-- Account section --}}
            <div class="sidebar-section-label">Account</div>
            <ul class="sidebar-menu">

                <li class="sidebar-item">
                    <a href="{{ route('user.logout') }}" class="sidebar-link sidebar-signout">
                        <span class="sidebar-icon"><i class="las la-sign-out-alt"></i></span>
                        <span class="sidebar-label">Sign Out</span>
                    </a>
                </li>

            </ul>

        </nav>
    </aside>
    {{-- ══════════════════════════════ END SIDEBAR ══════════════════════════════ --}}

    {{-- Main area --}}
    <div class="dash-main" id="dashMain">
        <div class="dash-content-wrapper">

            {{-- Page header bar --}}
            <div class="dash-page-header">
                <div>
                    <h4 class="dash-page-title">{{ __($pageTitle) }}</h4>
                </div>
            </div>

            @yield('content')

        </div>
    </div>

</div>

<script>
(function () {
    "use strict";
    var toggle   = document.getElementById('sidebarToggle');
    var close    = document.getElementById('sidebarClose');
    var sidebar  = document.getElementById('dashSidebar');
    var overlay  = document.getElementById('dashOverlay');

    function openSidebar() {
        sidebar.classList.add('open');
        overlay.classList.add('active');
        document.body.classList.add('sidebar-open');
    }
    function closeSidebar() {
        sidebar.classList.remove('open');
        overlay.classList.remove('active');
        document.body.classList.remove('sidebar-open');
    }
    if (toggle) toggle.addEventListener('click', function () {
        if (window.innerWidth >= 992) {
            document.body.classList.toggle('sidebar-collapsed');
            sidebar.classList.remove('open');
            overlay.classList.remove('active');
        } else {
            sidebar.classList.contains('open') ? closeSidebar() : openSidebar();
        }
    });
    if (close)   close.addEventListener('click', closeSidebar);
    if (overlay) overlay.addEventListener('click', closeSidebar);

    // Auto-expand submenu for active items
    document.querySelectorAll('.sidebar-submenu').forEach(function(sub) {
        if (sub.querySelector('a.active')) {
            sub.classList.add('show');
            var link = document.querySelector('[data-bs-target="#' + sub.id + '"], [href="#' + sub.id + '"]');
            if (link) link.setAttribute('aria-expanded', 'true');
        }
    });
})();
</script>
