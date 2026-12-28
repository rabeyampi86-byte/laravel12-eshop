@php
    // The menu, in groups. Each link: [permission, route name, icon, label].
    // A null permission means every admin user sees the link.
    $menu = [
        'Core' => [
            [null, 'admin.dashboard', 'bi-speedometer2', 'Dashboard'],
            ['view reports', 'admin.reports.index', 'bi-bar-chart', 'Reports'],
            ['deliver orders', 'admin.deliveries.index', 'bi-bicycle', 'My deliveries'],
        ],
        'Shop' => [
            ['manage products', 'admin.products.index', 'bi-box', 'Products'],
            ['manage orders', 'admin.orders.index', 'bi-receipt', 'Orders'],
            ['manage delivery', 'admin.delivery-slots.index', 'bi-clock', 'Delivery times'],
            ['manage posts', 'admin.posts.index', 'bi-newspaper', 'Posts'],
            ['manage categories', 'admin.categories.index', 'bi-tags', 'Categories'],
            ['manage coupons', 'admin.coupons.index', 'bi-ticket-perforated', 'Coupons'],
            ['manage shipping', 'admin.shipping.index', 'bi-truck', 'Shipping'],
        ],
        'People' => [
            ['manage users', 'admin.users.index', 'bi-people', 'Users'],
            ['manage roles', 'admin.roles.index', 'bi-shield-lock', 'Roles'],
        ],
    ];
    $user = auth()->user();
@endphp

{{-- The template's sidebar --}}
<nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
    <div class="sb-sidenav-menu">
        <div class="nav">
            @foreach ($menu as $heading => $links)
                @php
                    // Only the links this user may open
                    $links = array_filter($links, fn ($link) => ! $link[0] || $user->can($link[0]));
                @endphp
                {{-- A heading without any link for this user is left out --}}
                @if ($links)
                    <div class="sb-sidenav-menu-heading">{{ $heading }}</div>
                    @foreach ($links as [$permission, $route, $icon, $label])
                        @php
                            // "admin.products.index" is active on every admin.products.* page
                            $pattern = Str::endsWith($route, '.index')
                                ? Str::beforeLast($route, '.').'.*' : $route;
                        @endphp
                        <a href="{{ route($route) }}" @class([
                            'nav-link',
                            'active' => request()->routeIs($pattern),
                        ])>
                            <div class="sb-nav-link-icon"><i class="bi {{ $icon }}"></i></div>
                            {{ $label }}
                        </a>
                    @endforeach
                @endif
            @endforeach
        </div>
    </div>
    <div class="sb-sidenav-footer">
        <div class="small">Logged in as:</div>
        {{ $user->name }}
        <span class="text-capitalize">({{ $user->getRoleNames()->first() }})</span>
    </div>
</nav>
