
<nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">

    <div class="sb-sidenav-menu">
        <div class="nav">

            {{-- Dashboard --}}
            <div class="sb-sidenav-menu-heading">Core</div>

            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
               href="{{ route('admin.dashboard') }}">
                <div class="sb-nav-link-icon">
                    <i class="fas fa-tachometer-alt"></i>
                </div>
                Dashboard
            </a>


            {{-- Management --}}
            <div class="sb-sidenav-menu-heading">Management</div>

            @can('manage products')
            <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}"
               href="{{ route('admin.products.index') }}">
                <div class="sb-nav-link-icon">
                    <i class="fas fa-box"></i>
                </div>
                Products
            </a>
            @endcan


            @can('manage orders')
            <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"
               href="{{ route('admin.orders.index') }}">
                <div class="sb-nav-link-icon">
                    <i class="fas fa-receipt"></i>
                </div>
                Orders
            </a>
            @endcan


            @can('deliver orders')
            <a class="nav-link {{ request()->routeIs('admin.deliveries.*') ? 'active' : '' }}"
               href="{{ route('admin.deliveries.index') }}">
                <div class="sb-nav-link-icon">
                    <i class="fas fa-bicycle"></i>
                </div>
                My Deliveries
            </a>
            @endcan


            @can('manage delivery')
            <a class="nav-link {{ request()->routeIs('admin.delivery-slots.*') ? 'active' : '' }}"
               href="{{ route('admin.delivery-slots.index') }}">
                <div class="sb-nav-link-icon">
                    <i class="fas fa-clock"></i>
                </div>
                Delivery Times
            </a>
            @endcan


            {{-- Store Settings --}}
            <div class="sb-sidenav-menu-heading">Store Settings</div>

            @can('manage categories')
            <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
               href="{{ route('admin.categories.index') }}">
                <div class="sb-nav-link-icon">
                    <i class="fas fa-tags"></i>
                </div>
                Categories
            </a>
            @endcan


            @can('manage coupons')
            <a class="nav-link {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}"
               href="{{ route('admin.coupons.index') }}">
                <div class="sb-nav-link-icon">
                    <i class="fas fa-ticket-alt"></i>
                </div>
                Coupons
            </a>
            @endcan


            @can('manage shipping')
            <a class="nav-link {{ request()->routeIs('admin.shipping.*') ? 'active' : '' }}"
               href="{{ route('admin.shipping.index') }}">
                <div class="sb-nav-link-icon">
                    <i class="fas fa-truck"></i>
                </div>
                Shipping
            </a>
            @endcan


            {{-- Users and Permissions --}}
            <div class="sb-sidenav-menu-heading">Administration</div>

            @can('manage users')
            <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
               href="{{ route('admin.users.index') }}">
                <div class="sb-nav-link-icon">
                    <i class="fas fa-users"></i>
                </div>
                Users
            </a>
            @endcan


            @can('manage roles')
            <a class="nav-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}"
               href="{{ route('admin.roles.index') }}">
                <div class="sb-nav-link-icon">
                    <i class="fas fa-user-shield"></i>
                </div>
                Roles
            </a>
            @endcan


            @can('view reports')
            <a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"
               href="{{ route('admin.reports.index') }}">
                <div class="sb-nav-link-icon">
                    <i class="fas fa-chart-bar"></i>
                </div>
                Reports
            </a>
            @endcan


            @can('manage posts')
            <a class="nav-link {{ request()->routeIs('admin.posts.*') ? 'active' : '' }}"
               href="{{ route('admin.posts.index') }}">
                <div class="sb-nav-link-icon">
                    <i class="fas fa-newspaper"></i>
                </div>
                Posts
            </a>
            @endcan

        </div>
    </div>

    {{-- Sidebar Footer --}}
    <div class="sb-sidenav-footer">
        <div class="small">Logged in as:</div>
        {{ auth()->user()->name ?? 'Administrator' }}
    </div>

</nav>
