<div class="overlay"></div>
<div id="preloader"><div id="loader"></div></div>

<header class="dash-topbar" id="dashTopbar">
    <div class="dash-topbar-inner">

        {{-- Left: hamburger + brand --}}
        <div class="dash-topbar-left">
            <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
                <i class="las la-bars"></i>
            </button>
            <a href="{{ route('home') }}" class="dash-brand d-none d-lg-flex">
                <img src="{{ siteLogo('dark') }}" alt="{{ gs('site_name') }}" class="dash-brand-logo">
            </a>
        </div>

        {{-- Centre: page greeting (hidden xs) --}}
        @if(auth()->check())
        <div class="dash-topbar-center d-none d-md-flex">
            <span class="dash-greeting">
                @php
                    $hour = now()->hour;
                    $greet = $hour < 12 ? 'Good Morning' : ($hour < 17 ? 'Good Afternoon' : 'Good Evening');
                @endphp
                {{ $greet }}, <strong>{{ auth()->user()->firstname }}</strong>
            </span>
        </div>
        @endif

        {{-- Right: actions --}}
        <div class="dash-topbar-right">

            {{-- Support shortcut --}}
            <a href="{{ route('ticket.index') }}" class="topbar-icon-btn" title="Support Tickets">
                <i class="las la-headset"></i>
            </a>

            {{-- User menu --}}
            <div class="topbar-action dropdown">
                <button class="topbar-user-btn" data-bs-toggle="dropdown" aria-label="User menu">
                    <img src="{{ getImage('assets/images/user/profile/' . auth()->user()->image, '40x40', true) }}"
                         alt="{{ auth()->user()->fullname }}" class="topbar-avatar">
                    <span class="topbar-username d-none d-lg-inline">{{ auth()->user()->firstname }}</span>
                    <i class="las la-angle-down topbar-chevron d-none d-lg-inline"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end topbar-dropdown user-dropdown">
                    <div class="user-dropdown-header">
                        <img src="{{ getImage('assets/images/user/profile/' . auth()->user()->image, '60x60', true) }}"
                             alt="{{ auth()->user()->fullname }}" class="user-dropdown-avatar">
                        <div>
                            <p class="user-dropdown-name">{{ auth()->user()->fullname }}</p>
                            <span class="user-dropdown-email">{{ auth()->user()->email }}</span>
                        </div>
                    </div>
                    <div class="user-dropdown-body">
                        <a href="{{ route('user.profile.setting') }}" class="user-dropdown-item">
                            <i class="las la-user-circle"></i> Profile Settings
                        </a>
                        <a href="{{ route('user.twofactor') }}" class="user-dropdown-item">
                            <i class="las la-shield-alt"></i> 2FA Security
                        </a>
                        <a href="{{ route('user.change.password') }}" class="user-dropdown-item">
                            <i class="las la-lock"></i> Change Password
                        </a>
                        <a href="{{ route('ticket.index') }}" class="user-dropdown-item">
                            <i class="las la-headset"></i> Support
                        </a>
                    </div>
                    <div class="user-dropdown-footer">
                        <a href="{{ route('user.logout') }}" class="user-dropdown-signout">
                            <i class="las la-sign-out-alt"></i> Sign Out
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</header>
