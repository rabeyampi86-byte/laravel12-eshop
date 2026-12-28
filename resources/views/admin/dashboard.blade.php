@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    @php
        $user = auth()->user();
        // The template's four coloured cards: [colour, label, value, link, permission]
        $cards = [
            ['primary', 'Products', $products, 'admin.products.index', 'manage products'],
            ['warning', 'Low stock (5 or less)', $lowStock, 'admin.products.index',
                'manage products'],
            ['danger', 'Pending orders', $pending, 'admin.orders.index', 'manage orders'],
            ['success', 'Delivered sales', '৳'.number_format($sales, 2), 'admin.reports.index',
                'view reports'],
        ];
        // Each user sees only the cards for their own work
        $cards = array_filter($cards, fn ($card) => $user->can($card[4]));
    @endphp

    <div class="row">
        @foreach ($cards as [$colour, $label, $value, $route])
            <div class="col-xl-3 col-md-6">
                <div class="card bg-{{ $colour }} text-white mb-4">
                    <div class="card-body">
                        <div class="small">{{ $label }}</div>
                        <div class="fs-3 fw-bold">{{ $value }}</div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="{{ route($route) }}">
                            View details
                        </a>
                        <div class="small text-white"><i class="bi bi-chevron-right"></i></div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @can('view reports')
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-bar-chart me-1"></i>
                Sales, last 7 days
            </div>
            <div class="card-body">
                {{-- The chart's numbers travel to JavaScript in a data-* attribute --}}
                <canvas id="salesChart" height="80" data-chart="{{ json_encode($chart) }}"></canvas>
            </div>
        </div>
    @endcan

    @if (! $cards && $user->cannot('view reports'))
        <p>Welcome, {{ $user->name }}. Choose a page in the menu.</p>
    @endif
@endsection

{{-- Only the dashboard needs Chart.js, so only the dashboard loads it --}}
@can('view reports')
    @push('scripts')
        @vite('resources/js/dashboard-chart.js')
    @endpush
@endcan
