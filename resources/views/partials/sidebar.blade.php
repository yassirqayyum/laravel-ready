<!-- Sidebar -->
<aside class="sidebar">
    <div class="sidebar-shell">
        <button class="sidebar-close" type="button" aria-label="Close sidebar">
            <i class="bi bi-x-lg"></i>
        </button>

        <nav class="sidebar-nav">
            <ul class="nav-menu">

                @if(Auth::guard('web')->check())
                    @include('partials.links.list', [
                        'items' => config('links.backend')
                    ])
                @endif

                @if(Auth::guard('applicant')->check())
                    @include('partials.links.list', [
                        'items' => config('links.applicant')
                    ])
                @endif

            </ul>
        </nav>


        <!-- Sidebar Footer -->
        <div class="sidebar-footer">
            <div class="sidebar-account">
                <a href="#" class="sidebar-account-main">
                    <img src="{{ asset('storage/assets/images/default-profile.jpg') }}" alt="User"
                         class="sidebar-account-avatar">
                    @php
                        use Illuminate\Support\Facades\Auth;

                        $user = NULL;
                        $role = NULL;

                        if (Auth::guard('web')->check()) {
                            $user = Auth::guard('web')->user();
                            $role = 'Backend User';
                        }

                        if (Auth::guard('applicant')->check()) {
                            $user = Auth::guard('applicant')->user();
                            $role = 'Applicant';
                        }
                    @endphp

                    <div class="sidebar-account-meta">
                        <div class="sidebar-account-name"> {{ $user?->name ?? 'Guest User' }}</div>
                        <div class="sidebar-account-role"> {{ $role ?? 'Unknown Role' }}</div>
                    </div>
                </a>
                <div class="sidebar-account-actions">
                    <a href="#" class="sidebar-account-action" title="Settings">
                        <i class="bi bi-gear"></i>
                    </a>


                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="sidebar-account-action sidebar-account-logout" title="Logout">
                            <i class="bi bi-box-arrow-right"></i>
                        </button>
                    </form>

                </div>
            </div>

            <div class="sidebar-footer-links">
                <a href="#" class="sidebar-footer-link">
                    <i class="ph-light ph-headset"></i>
                    <span>Support Desk</span>
                </a>
                <a href="#" class="sidebar-footer-link">
                    <i class="ph-light ph-bell"></i>
                    <span>Alerts</span>
                </a>
            </div>
        </div>
    </div>
</aside>


<!-- Sidebar Overlay (Mobile) -->
<div class="sidebar-overlay"></div>
