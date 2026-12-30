@extends('layouts.admin')
@section('title', 'Orders')
@section('content')
<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">@yield('title')</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
            <li class="breadcrumb-item active">@yield('title')</li>
        </ol>
        <div class="card mb-4">
            <div class="card-body">
                DataTables is a third party plugin that is used to generate the demo table below. For more information about DataTables, please visit the
                <a target="_blank" href="https://datatables.net/">official DataTables documentation</a>
                .
            </div>
        </div>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                DataTable Example
            </div>
            <div class="card-body">
                <table id="datatablesSimple">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Delivery</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>
                            <td>{{ $order->name }}</td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                            <td>৳{{ $order->total }}</td>
                            <td>{{ strtoupper($order->payment_method) }}: {{ $order->payment_status }}</td>
                            <td>{{ ucfirst($order->status) }}</td>
                            <td class="small">
                                {{ $order->deliverySlot?->label ?? '-' }}<br>
                                {{ $order->deliveryUser?->name ?? 'Not given to anyone' }}
                            </td>
                            <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{route('admin.orders.show', $order) }}">View</a></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8">No orders yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Name</th>
                            <th>Position</th>
                            <th>Office</th>
                            <th>Age</th>
                            <th>Start date</th>
                            <th>Salary</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</main>
{{ $orders->links() }}
@endsection