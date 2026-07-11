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
                <span class="sidebar-profile-badge">
                    {{ auth()->user()->plan ? auth()->user()->plan->name : 'No Plan' }}
                </span>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="sidebar-nav" id="sidebarNav">

            {{-- Dashboard --}}
            <ul class="sidebar-menu">
                <li class="sidebar-item">
                    <a href="{{ route('user.home') }}" class="sidebar-link {{ menuActive('user.home') }}">
                        <span class="sidebar-icon"><i class="las la-home"></i></span>
                        <span class="sidebar-label">Dashboard</span>
                    </a>
                </li>
            </ul>

            {{-- Main section --}}
            <div class="sidebar-section-label">Main</div>
            <ul class="sidebar-menu">

                <li class="sidebar-item sidebar-has-children">
                    <a href="#awards-collapse" class="sidebar-link sidebar-link-toggle {{ menuActive(['user.awards*']) }}"
                       data-bs-toggle="collapse" role="button" aria-expanded="{{ request()->routeIs('user.awards*') ? 'true' : 'false' }}">
                        <span class="sidebar-icon"><i class="las la-trophy"></i></span>
                        <span class="sidebar-label">Awards</span>
                        <i class="las la-angle-right sidebar-arrow"></i>
                    </a>
                    <div class="collapse sidebar-submenu {{ request()->routeIs('user.awards*') ? 'show' : '' }}" id="awards-collapse">
                        <ul class="sidebar-sub">
                            <li><a href="{{ route('user.awards.dashboard') }}" class="{{ menuActive('user.awards.dashboard') }}"><i class="las la-medal"></i> Current Awards</a></li>
                            <li><a href="{{ route('user.awards.achievements') }}" class="{{ menuActive('user.awards.achievements') }}"><i class="las la-star"></i> Achievements</a></li>
                            <li><a href="{{ route('user.awards.progress') }}" class="{{ menuActive('user.awards.progress') }}"><i class="las la-chart-line"></i> Progress</a></li>
                        </ul>
                    </div>
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('user.plan.index') }}" class="sidebar-link {{ menuActive('user.plan.index') }}">
                        <span class="sidebar-icon"><i class="las la-layer-group"></i></span>
                        <span class="sidebar-label">Projects</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('user.my.ref') }}" class="sidebar-link {{ menuActive('user.my.ref') }}">
                        <span class="sidebar-icon"><i class="las la-user-friends"></i></span>
                        <span class="sidebar-label">My Referrals</span>
                    </a>
                </li>

                <li class="sidebar-item sidebar-has-children">
                    <a href="#addaccount-collapse" class="sidebar-link sidebar-link-toggle {{ menuActive(['user.showUserForm*']) }}"
                       data-bs-toggle="collapse" role="button" aria-expanded="{{ request()->routeIs('user.showUserForm*') ? 'true' : 'false' }}">
                        <span class="sidebar-icon"><i class="las la-user-plus"></i></span>
                        <span class="sidebar-label">Add Account</span>
                        <i class="las la-angle-right sidebar-arrow"></i>
                    </a>
                    <div class="collapse sidebar-submenu {{ request()->routeIs('user.showUserForm*') ? 'show' : '' }}" id="addaccount-collapse">
                        <ul class="sidebar-sub">
                            <li><a href="{{ route('user.showUserForm1') }}" class="{{ menuActive('user.showUserForm1') }}"><i class="las la-file-alt"></i> Normal Registration</a></li>
                            <li><a href="{{ route('user.showUserForm') }}" class="{{ menuActive('user.showUserForm') }}"><i class="las la-magic"></i> Wizard Registration</a></li>
                        </ul>
                    </div>
                </li>

            </ul>

            {{-- Network section --}}
            <div class="sidebar-section-label">Network</div>
            <ul class="sidebar-menu">

                <li class="sidebar-item sidebar-has-children">
                    <a href="#binary-collapse" class="sidebar-link sidebar-link-toggle {{ menuActive(['user.my.tree', 'user.pv.log', 'user.binary.list']) }}"
                       data-bs-toggle="collapse" role="button" aria-expanded="{{ request()->routeIs('user.my.tree') || request()->routeIs('user.pv.log') || request()->routeIs('user.binary.list') ? 'true' : 'false' }}">
                        <span class="sidebar-icon"><i class="las la-sitemap"></i></span>
                        <span class="sidebar-label">Binary</span>
                        <i class="las la-angle-right sidebar-arrow"></i>
                    </a>
                    <div class="collapse sidebar-submenu {{ request()->routeIs('user.my.tree') || request()->routeIs('user.pv.log') || request()->routeIs('user.binary.list') ? 'show' : '' }}" id="binary-collapse">
                        <ul class="sidebar-sub">
                            <li><a href="{{ route('user.my.tree') }}" class="{{ menuActive('user.my.tree') }}"><i class="las la-network-wired"></i> My Tree</a></li>
                            <li><a href="{{ route('user.binary.list') }}" class="{{ menuActive('user.binary.list') }}"><i class="las la-list-ul"></i> Binary List</a></li>
                            <li><a href="{{ route('user.pv.log') }}" class="{{ menuActive('user.pv.log') }}"><i class="las la-list-alt"></i> PV Log</a></li>
                        </ul>
                    </div>
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('user.stockist.find') }}" class="sidebar-link {{ menuActive('user.stockist.find') }}">
                        <span class="sidebar-icon"><i class="las la-store"></i></span>
                        <span class="sidebar-label">Find Stockist</span>
                    </a>
                </li>

                @if(checkIfStockistIsActive(auth()->user()->id))
                <li class="sidebar-item">
                    <a href="{{ route('user.stockist.dashboard') }}" class="sidebar-link {{ menuActive('user.stockist.dashboard') }}">
                        <span class="sidebar-icon"><i class="las la-warehouse"></i></span>
                        <span class="sidebar-label">Stockist Dashboard</span>
                    </a>
                </li>
                @endif

            </ul>

            {{-- Products section --}}
            <div class="sidebar-section-label">Products</div>
            <ul class="sidebar-menu">

                <li class="sidebar-item sidebar-has-children">
                    <a href="#products-collapse" class="sidebar-link sidebar-link-toggle {{ menuActive(['user.products', 'user.product*', 'user.orders*']) }}"
                       data-bs-toggle="collapse" role="button" aria-expanded="{{ request()->routeIs('user.products') || request()->routeIs('user.product*') || request()->routeIs('user.orders*') ? 'true' : 'false' }}">
                        <span class="sidebar-icon"><i class="las la-box-open"></i></span>
                        <span class="sidebar-label">Product MGT</span>
                        <i class="las la-angle-right sidebar-arrow"></i>
                    </a>
                    <div class="collapse sidebar-submenu {{ request()->routeIs('user.products') || request()->routeIs('user.orders*') ? 'show' : '' }}" id="products-collapse">
                        <ul class="sidebar-sub">
                            <li><a href="{{ route('user.products') }}" class="{{ menuActive('user.products') }}"><i class="las la-tag"></i> Products</a></li>
                            <li><a href="{{ route('user.orders.index') }}" class="{{ menuActive('user.orders.index') }}"><i class="las la-receipt"></i> Orders</a></li>
                        </ul>
                    </div>
                </li>

            </ul>

            {{-- Finance section --}}
            <div class="sidebar-section-label">Finance</div>
            <ul class="sidebar-menu">

                <li class="sidebar-item">
                    <a href="{{ route('user.deposit.index') }}" class="sidebar-link {{ menuActive(['user.deposit*']) }}">
                        <span class="sidebar-icon"><i class="las la-arrow-circle-down"></i></span>
                        <span class="sidebar-label">Deposit</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('user.withdraw.index') }}" class="sidebar-link {{ menuActive('user.withdraw*') }}">
                        <span class="sidebar-icon"><i class="las la-arrow-circle-up"></i></span>
                        <span class="sidebar-label">Withdraw</span>
                    </a>
                </li>

                <li class="sidebar-item sidebar-has-children">
                    <a href="#transfers-collapse" class="sidebar-link sidebar-link-toggle {{ menuActive(['user.transfer*', 'user.bonus.transfer', 'user.btransfer*']) }}"
                       data-bs-toggle="collapse" role="button" aria-expanded="{{ request()->routeIs('user.transfer*') || request()->routeIs('user.bonus.transfer') || request()->routeIs('user.btransfer*') ? 'true' : 'false' }}">
                        <span class="sidebar-icon"><i class="las la-exchange-alt"></i></span>
                        <span class="sidebar-label">Transfers</span>
                        <i class="las la-angle-right sidebar-arrow"></i>
                    </a>
                    <div class="collapse sidebar-submenu {{ request()->routeIs('user.transfer*') || request()->routeIs('user.bonus.transfer') || request()->routeIs('user.btransfer*') ? 'show' : '' }}" id="transfers-collapse">
                        <ul class="sidebar-sub">
                            <li><a href="{{ route('user.transfer.index') }}" class="{{ menuActive('user.transfer.index') }}"><i class="las la-coins"></i> Bonus Transfer</a></li>
                            <li><a href="{{ route('user.bonus.transfer') }}" class="{{ menuActive('user.bonus.transfer') }}"><i class="las la-level-up-alt"></i> Unilevel Transfer</a></li>
                            <li><a href="{{ route('user.btransfer.index') }}" class="{{ menuActive('user.btransfer.index') }}"><i class="las la-wallet"></i> Balance Transfer</a></li>
                        </ul>
                    </div>
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('user.transactions') }}" class="sidebar-link {{ menuActive('user.transactions') }}">
                        <span class="sidebar-icon"><i class="las la-history"></i></span>
                        <span class="sidebar-label">Transactions</span>
                    </a>
                </li>

                @if(auth()->user()->isRoyaltyMember())
                <li class="sidebar-item">
                    <a href="{{ route('user.royalty.wallet') }}" class="sidebar-link {{ menuActive('user.royalty.wallet') }}">
                        <span class="sidebar-icon"><i class="las la-gem"></i></span>
                        <span class="sidebar-label">Royalty Wallet</span>
                    </a>
                </li>
                @endif

            </ul>

            {{-- Settings section --}}
            <div class="sidebar-section-label">Settings</div>
            <ul class="sidebar-menu">

                <li class="sidebar-item">
                    <a href="{{ route('user.profile.setting') }}" class="sidebar-link {{ menuActive('user.profile.setting') }}">
                        <span class="sidebar-icon"><i class="las la-user-cog"></i></span>
                        <span class="sidebar-label">Profile</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('user.twofactor') }}" class="sidebar-link {{ menuActive('user.twofactor') }}">
                        <span class="sidebar-icon"><i class="las la-shield-alt"></i></span>
                        <span class="sidebar-label">2FA Security</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('user.change.password') }}" class="sidebar-link {{ menuActive('user.change.password') }}">
                        <span class="sidebar-icon"><i class="las la-lock"></i></span>
                        <span class="sidebar-label">Password</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('ticket.index') }}" class="sidebar-link {{ menuActive('ticket*') }}">
                        <span class="sidebar-icon"><i class="las la-headset"></i></span>
                        <span class="sidebar-label">Support</span>
                    </a>
                </li>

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

            {{-- Page header bar (mobile only title + toggle) --}}
            <div class="dash-page-header">
                <div>
                    <h4 class="dash-page-title">{{ __($pageTitle) }}</h4>
                </div>
            </div>

            {{-- KYC rejection modal --}}
            @if (auth()->user()->kv == \App\Constants\Status::KYC_UNVERIFIED && auth()->user()->kyc_rejection_reason)
            <div class="alert alert-danger alert-dismissible d-flex align-items-center mb-4" role="alert">
                <i class="las la-exclamation-circle me-2 fs-5"></i>
                <div>KYC Rejected: {{ auth()->user()->kyc_rejection_reason }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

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
    var main     = document.getElementById('dashMain');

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
        sidebar.classList.contains('open') ? closeSidebar() : openSidebar();
    });
    if (close)   close.addEventListener('click', closeSidebar);
    if (overlay) overlay.addEventListener('click', closeSidebar);

    // Desktop collapsed toggle
    if (window.innerWidth >= 992) {
        toggle.addEventListener('click', function () {
            document.body.classList.toggle('sidebar-collapsed');
            sidebar.classList.remove('open');
            overlay.classList.remove('active');
        });
    }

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
