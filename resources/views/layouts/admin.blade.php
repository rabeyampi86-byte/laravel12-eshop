<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Admin</title>
    {{-- The template's CSS. It includes Bootstrap, so admin.css does not import it again. --}}
    <link rel="stylesheet" href="{{ asset('admin-template/css/styles.css') }}">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>

{{-- sb-nav-fixed keeps the top bar and the sidebar in place when the page scrolls --}}
<body class="sb-nav-fixed">
    @include('layouts.partials.admin-topnav')

    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            @include('layouts.partials.admin-sidebar')
        </div>

        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4">@yield('title')</h1>
                    <ol class="breadcrumb mb-4">
                        @unless (request()->routeIs('admin.dashboard'))
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                            </li>
                        @endunless
                        <li class="breadcrumb-item active">@yield('title')</li>
                    </ol>

                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger">{{ $errors->first() }}</div>
                    @endif

                    @yield('content')
                </div>
            </main>
            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="small text-muted">Copyright &copy; My Shop {{ date('Y') }}</div>
                </div>
            </footer>
        </div>
    </div>

    {{-- The template's script: the button that hides and shows the sidebar --}}
    <script src="{{ asset('admin-template/js/scripts.js') }}"></script>
    {{-- Scripts that only some pages need, such as the dashboard's chart --}}
    @stack('scripts')
</body>

</html>
