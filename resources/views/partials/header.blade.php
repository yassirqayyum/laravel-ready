<header class="header">
    <div class="header-left">
        <button class="sidebar-toggle" title="Toggle Sidebar" aria-label="Toggle sidebar">
        <span class="menu-lines" aria-hidden="true">
          <span></span>
          <span></span>
          <span></span>
        </span>
        </button>

        <a href="{{url('/')}}" class="header-brand" aria-label="HRM-KIU home">
        <span class="header-logo">
          <img src="{{ asset('storage/assets/images/logo.webp') }}" alt="HRM-KIU">
        </span>
            <span class="header-context">
          <strong class="header-context-title">HRM-KIU</strong>
        </span>
        </a>
    </div>

    <div class="header-search-wrap">
        <form class="search-form" action="#" method="GET">
            <i class="bi bi-search search-icon"></i>
            <input type="search" name="q" placeholder="Search projects, invoices, users..." autocomplete="off">
            <kbd class="search-shortcut">/</kbd>
        </form>
    </div>

    <div class="header-right">
        <div class="header-actions-desktop">


            <div class="header-action-wrap dropdown notification-dropdown">
                <button class="header-action dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" title="Notifications">
                    <i class="bi bi-bell"></i>
                    <span class="header-badge">4</span>
                </button>
{{--                <div class="dropdown-menu dropdown-menu-end notification-menu">--}}
{{--                    <div class="notification-header">--}}
{{--                        <div>--}}
{{--                            <h6>Notifications</h6>--}}
{{--                            <span>4 unread</span>--}}
{{--                        </div>--}}
{{--                        <a href="#" data-notification-action="mark-all-read">Mark all read</a>--}}
{{--                    </div>--}}
{{--                    <div class="notification-summary">--}}
{{--                        <a href="#" class="notification-summary-item">--}}
{{--                            <strong>7</strong>--}}
{{--                            <span>Today</span>--}}
{{--                        </a>--}}
{{--                        <a href="#" class="notification-summary-item">--}}
{{--                            <strong>23</strong>--}}
{{--                            <span>This week</span>--}}
{{--                        </a>--}}
{{--                        <a href="#" class="notification-summary-item">--}}
{{--                            <strong>3</strong>--}}
{{--                            <span>Approvals</span>--}}
{{--                        </a>--}}
{{--                    </div>--}}
{{--                    <div class="notification-list">--}}
{{--                        <div class="notification-item unread">--}}
{{--                            <span class="notification-dot"></span>--}}
{{--                            <div class="notification-icon info"><i class="bi bi-rocket-takeoff"></i></div>--}}
{{--                            <div class="notification-content">--}}
{{--                                <div class="notification-title">Deploy ready</div>--}}
{{--                                <div class="notification-text">Sprint release passed QA validation.</div>--}}
{{--                                <span class="notification-time">5m ago</span>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="notification-item unread">--}}
{{--                            <span class="notification-dot"></span>--}}
{{--                            <img src="assets/img/avatars/avatar-2.webp" alt="" class="notification-avatar">--}}
{{--                            <div class="notification-content">--}}
{{--                                <div class="notification-title">Mia sent feedback</div>--}}
{{--                                <div class="notification-text">Please review updated dashboard spacing.</div>--}}
{{--                                <span class="notification-time">21m ago</span>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="notification-item unread">--}}
{{--                            <span class="notification-dot"></span>--}}
{{--                            <div class="notification-icon warning"><i class="bi bi-exclamation-triangle"></i></div>--}}
{{--                            <div class="notification-content">--}}
{{--                                <div class="notification-title">Storage alert</div>--}}
{{--                                <div class="notification-text">Media bucket reached 81% usage.</div>--}}
{{--                                <span class="notification-time">58m ago</span>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="notification-item unread">--}}
{{--                            <span class="notification-dot"></span>--}}
{{--                            <div class="notification-icon success"><i class="bi bi-check2-circle"></i></div>--}}
{{--                            <div class="notification-content">--}}
{{--                                <div class="notification-title">Payment received</div>--}}
{{--                                <div class="notification-text">Invoice #INV-3921 settled successfully.</div>--}}
{{--                                <span class="notification-time">2h ago</span>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div class="notification-footer">--}}
{{--                        <a href="#">Open notification center <i class="bi bi-arrow-right"></i></a>--}}
{{--                    </div>--}}
{{--                </div>--}}
            </div>



            <button class="header-action theme-toggle" title="Toggle Theme">
                <i class="ph-light ph-moon-stars theme-icon-dark"></i>
                <i class="ph-light ph-sun theme-icon-light"></i>
            </button>

            <div class="header-action-wrap dropdown user-dropdown">
                @php
                    use Illuminate\Support\Facades\Auth;

                    $user = null;
                    $role = null;

                    if (Auth::guard('web')->check()) {
                        $user = Auth::guard('web')->user();
                        $role = 'Backend User';
                    }

                    if (Auth::guard('applicant')->check()) {
                        $user = Auth::guard('applicant')->user();
                        $role = 'Applicant';
                    }
                @endphp

                <button class="dropdown-toggle user-trigger" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="{{ asset('storage/assets/images/default-profile.jpg') }}" alt="User" class="user-avatar">

                    <div class="user-brief">
        <span class="user-name">
            {{ $user?->name ?? 'Guest User' }}
        </span>

                        <span class="user-role">
            {{ $role ?? 'Unknown Role' }}
        </span>
                    </div>
                </button>

                <div class="dropdown-menu dropdown-menu-end user-menu">
                    <div class="user-menu-body">
                        <a class="user-menu-item" href="#">
                            <i class="bi bi-person"></i>
                            <span>My Profile</span>
                        </a>
                        <a class="user-menu-item" href="#">
                            <i class="bi bi-activity"></i>
                            <span>Activity Log</span>
                        </a>
                    </div>
                    <div class="user-menu-footer">


                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="user-menu-logout" >
                                <i class="bi bi-box-arrow-right"></i>
                                <span>Sign Out</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="header-actions-mobile">
            <button class="header-action search-toggle" title="Search">
                <i class="bi bi-search"></i>
            </button>

            <button class="header-action mobile-menu-toggle" title="More">
                <i class="bi bi-three-dots"></i>
            </button>
        </div>
    </div>
</header>
<div class="mobile-search">
    <form class="search-form" action="#" method="GET">
        <input type="search" name="q" placeholder="Search..." autocomplete="off">
        <button type="submit"><i class="bi bi-search"></i></button>
    </form>
</div>


<div class="mobile-header-menu">
    <div class="mobile-header-menu-content">
        <button class="mobile-menu-item theme-toggle" title="Toggle Theme">
            <i class="ph-light ph-moon-stars theme-icon-dark"></i>
            <i class="ph-light ph-sun theme-icon-light"></i>
            <span class="mobile-menu-label">Theme</span>
        </button>

        <a href="#" class="mobile-menu-item">
            <i class="bi bi-bell"></i>
            <span class="badge">4</span>
            <span class="mobile-menu-label">Alerts</span>
        </a>


        <a href="#" class="mobile-menu-item">
            <i class="bi bi-person"></i>
            <span class="mobile-menu-label">Profile</span>
        </a>

        <a href="#" class="mobile-menu-item">
            <i class="bi bi-sliders"></i>
            <span class="mobile-menu-label">Settings</span>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="user-menu-logout" >
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign Out</span>
            </button>
        </form>
    </div>
</div>


