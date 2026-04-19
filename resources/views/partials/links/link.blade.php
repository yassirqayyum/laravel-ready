@if(isset($item['type']) && $item['type'] === 'heading')

    <li class="nav-heading">
        <span>{{ $item['title'] }}</span>
    </li>

@else

    @php
        $level = $level ?? 0;

        $user = Auth::guard('web')->check()
            ? Auth::guard('web')->user()
            : Auth::guard('applicant')->user();
        $role = Auth::guard('web')->check() ? 'backend' : 'applicant';
        $hasRole = in_array($role, $item['roles'] ?? []);
        $hasPermission = true;
        if (!empty($item['permissions'])) {
            foreach ($item['permissions'] as $perm) {
                if (!$user?->can($perm)) {
                    $hasPermission = false;
                    break;
                }
            }
        }

        $isActive = false;

        if (!empty($item['route'])) {
            $isActive = request()->routeIs($item['route']);
        }

        if (!empty($item['url'])) {
            $url = trim($item['url'], '/');
            $isActive = $isActive || request()->is($url) || request()->is($url.'/*');
        }

        $hasActiveChild = function ($children) use (&$hasActiveChild) {

            foreach ($children as $child) {

                if (!empty($child['route']) && request()->routeIs($child['route'])) {
                    return true;
                }

                if (!empty($child['url'])) {
                    $childUrl = trim($child['url'], '/');

                    if (request()->is($childUrl) || request()->is($childUrl.'/*')) {
                        return true;
                    }
                }

                if (!empty($child['child_menus']) && $hasActiveChild($child['child_menus'])) {
                    return true;
                }
            }

            return false;
        };

        $childActive = !empty($item['child_menus'])
            ? $hasActiveChild($item['child_menus'])
            : false;
    @endphp

    @if($hasRole && $hasPermission)

        @php

            $link = 'javascript:void(0)';

            if (!empty($item['route'])) {
                $link = route($item['route']);
            } elseif (!empty($item['url'])) {
                $link = url($item['url']);
            }
        @endphp

        <li class="nav-item
            {{ !empty($item['child_menus']) ? 'has-submenu' : '' }}
            {{ $childActive ? 'open' : '' }}">

            <a href="{{ $link }}"
               class="nav-link {{ $isActive || $childActive ? 'active' : '' }}">

                @if($level === 0)
                    <span class="nav-icon">{!! $item['icon'] ?? '' !!}</span>
                @else
                    <span class="nav-dot"></span>
                @endif

                <span class="nav-text">{{ $item['title'] }}</span>

                @if(!empty($item['badge']))
                    <span class="nav-badge">{{ $item['badge'] }}</span>
                @endif

                @if(!empty($item['child_menus']))
                    <span class="nav-arrow">
                        <i class="bi bi-chevron-right"></i>
                    </span>
                @endif

            </a>

            @if(!empty($item['child_menus']))
                <ul class="nav-submenu {{ $childActive ? 'show' : '' }}">
                    @include('partials.links.list', [
                        'items' => $item['child_menus'],
                        'level' => $level + 1
                    ])
                </ul>
            @endif

        </li>

    @endif

@endif
