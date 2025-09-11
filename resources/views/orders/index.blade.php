@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 fw-bold">🛒 Order List</h2>
    <p class="text-muted mb-4">
        These are the <span class="fw-bold text-warning">orders that have not been paid</span> yet.
    </p>

    {{-- Notification --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Buttons for user role only --}}
    @if(Auth::user()->role === 'user')
    <div class="d-flex justify-content-between mb-3">
        <a href="{{ route('orders.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Order
        </a>

        @if($orders->count() > 0)
            <a href="{{ route('orders.checkout') }}" class="btn btn-warning">
                <i class="fas fa-credit-card"></i> Payment
            </a>
        @else
            <button class="btn btn-warning" disabled data-bs-toggle="tooltip" title="Add an order first">
                <i class="fas fa-credit-card"></i> Payment
            </button>
        @endif
    </div>
    @endif

    @if($orders->count() > 0)
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle text-center">
                        <thead class="table-primary text-dark">
                            <tr>
                                <th>No</th>
                                <th>No Order</th>
                                @if(Auth::user()->role === 'admin')
                                    <th>Customers</th>
                                @endif
                                <th>Medicine Name</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Total Price</th>
                                @if(Auth::user()->role === 'user')
                                    <th>Action</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $index => $order)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @if($order->order_number)
                                        <span class="badge bg-secondary">{{ $order->order_number }}</span>
                                    @else
                                        -
                                    @endif
                                </td>

                                @if(Auth::user()->role === 'admin')
                                    <td>{{ $order->user->name ?? '-' }}</td>
                                @endif

                                <td>{{ $order->medicine->name ?? '-' }}</td>
                                <td>{{ $order->quantity }}</td>
                                <td>Rp {{ number_format($order->price_each, 0, ',', '.') }}</td>
                                <td><strong class="text-success">Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong></td>

                                @if(Auth::user()->role === 'user')
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('orders.edit', $order->id) }}" 
                                            class="btn btn-sm btn-outline-warning rounded-pill px-3"
                                            data-bs-toggle="tooltip" title="Edit">
                                            Edit
                                        </a>
                                        <form action="{{ route('orders.destroy', $order->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn btn-sm btn-outline-danger rounded-pill px-3"
                                                    onclick="return confirm('Are you sure you want to delete this order?')"
                                                    data-bs-toggle="tooltip" title="Delete">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                @endif
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-info text-center shadow-sm rounded-3">
            <i class="fas fa-info-circle me-2"></i> No orders yet. Let's add an order!
        </div>
    @endif
</div>

{{-- Custom Table Style (opsional, biar konsisten dengan history) --}}
<style>
    .table td, .table th {
        vertical-align: middle;
    }
    .badge {
        font-size: 0.85rem;
    }
</style>
@endsection
