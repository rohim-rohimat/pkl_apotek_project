@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 fw-bold">📜 Payment History</h2>
    <p class="text-muted mb-4">
    Below are the orders that have been <span class="fw-bold text-success">successfully paid</span>.
</p>

    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center">
                    <thead class="table-primary text-dark">
                        <tr>
                            <th>No</th>
                            <th>Order No</th>
                            <th>Invoice</th>
                            <th>Date</th>
                            <th>User</th>
                            <th>Subtotal</th>
                            <th>Discount</th>
                            <th>Total</th>
                            <th>Pay</th>
                            <th>refund</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $trx)
                        <tr>
                            {{-- Nomor urut berlanjut antar halaman --}}
                            <td>{{ ($transactions->currentPage() - 1) * $transactions->perPage() + $loop->iteration }}</td>
                            <td>
                                @if($trx->orders->isNotEmpty())
                                    @foreach($trx->orders as $order)
                                        <span class="badge bg-info">{{ $order->order_number }}</span><br>
                                    @endforeach
                                @else
                                    -
                                @endif
                            </td>
                            <td><span class="badge bg-secondary">{{ $trx->invoice_number }}</span></td>
                            <td>
                                {{ $trx->transaction_date ? $trx->transaction_date->format('d M Y H:i') : '-' }}
                            </td>
                            <td>{{ $trx->user->name ?? '-' }}</td>
                            <td>Rp {{ number_format($trx->subtotal, 0, ',', '.') }}</td>
                            <td>
                                {{ $trx->discount_percent }}% <br>
                                <small class="text-muted">(Rp {{ number_format($trx->discount_amount, 0, ',', '.') }})</small>
                            </td>
                            <td><strong class="text-success">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</strong></td>
                            <td>Rp {{ number_format($trx->amount_paid, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($trx->change, 0, ',', '.') }}</td>
                            <td>
                                @if($trx->status === 'pending')
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @elseif($trx->status === 'paid')
                                    <span class="badge bg-success">Paid</span>
                                @elseif($trx->status === 'canceled')
                                    <span class="badge bg-danger">Canceled</span>
                                @endif
                            </td>
                            <td>
                                @if(auth()->user()->role === 'user' && $trx->status === 'pending')
                                    <button class="btn btn-sm btn-outline-warning rounded-pill px-3 view-pending-btn"
                                        data-invoice="{{ $trx->invoice_number }}">
                                        View
                                    </button>
                                @elseif(auth()->user()->role === 'admin')
                                    <a href="{{ route('orders.index', ['invoice' => $trx->invoice_number]) }}" 
                                    class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        View
                                    </a>
                                @else
                                    <a href="{{ route('orders.receipt', ['transaction_id' => $trx->id, 'from' => 'history']) }}" 
                                    class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        View
                                    </a>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="11" class="text-center text-muted">
                                <i class="bi bi-inbox"></i> Belum ada transaksi pembayaran.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination di bawah tabel --}}
            <div class="d-flex justify-content-between align-items-center mt-3 px-2">
                <div class="text-muted small">
                   Displaying
                    <strong>{{ $transactions->firstItem() }}</strong> 
                   until 
                    <strong>{{ $transactions->lastItem() }}</strong> 
                   of the total<strong>{{ $transactions->total() }}</strong> data
                </div>
                <div>
                    {{ $transactions->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Custom Pagination Style --}}
<style>
    .pagination {
        margin: 0;
    }

    .pagination .page-item .page-link {
        border-radius: 50% !important;
        margin: 0 3px;
        color: #0d6efd;
        font-weight: 500;
        box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        transition: all 0.2s;
    }

    .pagination .page-item .page-link:hover {
        background-color: #0d6efd;
        color: #fff;
    }

    .pagination .page-item.active .page-link {
        background-color: #0d6efd;
        border-color: #0d6efd;
        color: #fff;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const buttons = document.querySelectorAll('.view-pending-btn');
    buttons.forEach(btn => {
        btn.addEventListener('click', function() {
            const invoice = this.getAttribute('data-invoice');
            Swal.fire({
                icon: 'warning',
                title: 'Not yet paid!',
                html: `Transaction <strong>${invoice}</strong> unpaid. Please make the payment first.`,
                confirmButtonColor: '#0d6efd',
                confirmButtonText: 'OK'
            });
        });
    });
});
</script>

@endsection
