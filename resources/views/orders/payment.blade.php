@extends('layouts.app')

@section('content')
<div class="container py-4 payment-container">
    <h3 class="page-title">Payment</h3>

    {{-- Notifikasi --}}
    @if(session('error'))
        <div class="alert alert-danger alert-custom alert-dismissible fade show mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-times-circle me-2"></i>
                <strong>{{ session('error') }}</strong>
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8 mb-4">
            {{-- Orders Summary --}}
            <div class="card card-custom mb-4">
                <div class="card-header card-header-custom">
                    <i class="fas fa-receipt me-2"></i> Order Summary
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-custom table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Medicine</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $index => $order)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <span class="medicine-name">{{ $order->medicine->name ?? '-' }}</span>
                                    </td>
                                    <td>{{ $order->quantity }}</td>
                                    <td class="price">Rp {{ number_format($order->price_each,0,',','.') }}</td>
                                    <td class="price">Rp {{ number_format($order->total_price,0,',','.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="4" class="text-end">Subtotal</th>
                                    <th class="price">Rp {{ number_format($subtotal,0,',','.') }}</th>
                                </tr>
                                <tr>
                                    <th colspan="4" class="text-end">
                                        Discount 
                                        <span class="discount-badge ms-2">{{ $discountPercent }}%</span>
                                    </th>
                                    <th class="text-danger">- Rp {{ number_format($discountAmount,0,',','.') }}</th>
                                </tr>
                                <tr class="total-row">
                                    <th colspan="4" class="text-end">Total payment</th>
                                    <th class="price">Rp {{ number_format($total,0,',','.') }}</th>
                                </tr>
                            </tfoot>
                        </table>
                        {{-- Discount Info --}}
                        <div class="p-3 bg-light border-top">
                            @if($discountPercent > 0)
                                <small class="text-success fst-italic">
                                    🎉 Congratulations! You have spent Rp {{ number_format($subtotal, 0, ',', '.') }} 
                                    and earned a {{ $discountPercent }}% discount.
                                </small>
                            @else
                                <small class="text-muted fst-italic">
                                    💡 Spend at least Rp {{ number_format(50000, 0, ',', '.') }} to get a 10% discount.
                                </small>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            {{-- Payment Form --}}
            <form action="{{ route('orders.processPayment') }}" method="POST" class="payment-form">
                @csrf
                <input type="hidden" name="transaction_id" value="{{ $transaction->id }}">

                <h5 class="mb-4"><i class="fas fa-credit-card me-2"></i> Payment Method</h5>
                
                <div class="mb-4">
                    <div class="payment-method-card selected" data-method="cash">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method" id="cash" value="cash" checked>
                            <label class="form-check-label d-flex align-items-center" for="cash">
                                <i class="fas fa-money-bill-wave"></i>
                                <span>Cash</span>
                            </label>
                        </div>
                    </div>                    
                        {{-- QRIS --}}
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="payment_method" id="qris" value="qris">
                            <label class="form-check-label fw-bold" for="qris">
                                📱 QRIS 
                            </label>
                            <small class="text-danger fst-italic d-block ms-4">Coming Soon</small>
                        </div>

                        {{-- Bank Transfer --}}
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="payment_method" id="bank_transfer" value="bank_transfer">
                            <label class="form-check-label fw-bold" for="bank_transfer">
                                🏦 Bank Transfer 
                            </label>
                            <small class="text-danger fst-italic d-block ms-4">Coming Soon</small>
                        </div>
                </div>

                {{-- Input uang dibayar (hanya tampil kalau pilih Cash) --}}
                <div class="mb-4" id="cash_input">
                    <label for="amount_paid" class="form-label fw-semibold">Money Paid</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" name="amount_paid" id="amount_paid" class="form-control" min="{{ $total }}" placeholder="Masukkan nominal" required>
                    </div>
                    <div class="form-text">Enter the amount of money the customer paid</div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('orders.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i> Back
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-cash-register me-2"></i> Payment Process
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Script untuk toggle input cash --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const paymentCards = document.querySelectorAll('.payment-method-card');
        paymentCards.forEach(card => {
            card.addEventListener('click', function() {
                paymentCards.forEach(c => c.classList.remove('selected'));
                this.classList.add('selected');
                const radio = this.querySelector('input[type="radio"]');
                radio.checked = true;
                const cashInput = document.getElementById('cash_input');
                if (radio.value === 'cash') {
                    cashInput.style.display = 'block';
                } else {
                    cashInput.style.display = 'none';
                }
            });
        });
    });
</script>

{{-- Styling copy dari versi pertama --}}
<style>
    :root {
        --primary-color: #4361ee;
        --secondary-color: #3f37c9;
        --accent-color: #4895ef;
        --light-color: #f8f9fa;
        --dark-color: #212529;
        --success-color: #4cc9f0;
        --border-radius: 12px;
        --box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }
    body { background-color: #f5f7fb; color: #333; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    .payment-container { max-width: 1200px; margin: 0 auto; }
    .page-title { color: var(--primary-color); font-weight: 700; margin-bottom: 1.5rem; position: relative; padding-bottom: 0.5rem; }
    .page-title:after { content: ''; position: absolute; bottom: 0; left: 0; width: 60px; height: 4px; background: var(--accent-color); border-radius: 2px; }
    .card-custom { border: none; border-radius: var(--border-radius); box-shadow: var(--box-shadow); transition: transform 0.3s ease; }
    .card-custom:hover { transform: translateY(-5px); }
    .card-header-custom { background: linear-gradient(120deg, var(--primary-color), var(--secondary-color)); color: white; border-radius: var(--border-radius) var(--border-radius) 0 0 !important; padding: 1rem 1.5rem; font-weight: 600; }
    .table-custom { border-radius: var(--border-radius); overflow: hidden; }
    .table-custom thead th { background-color: #e9ecef; color: var(--dark-color); font-weight: 600; border: none; padding: 1rem; }
    .table-custom tbody td { padding: 1rem; vertical-align: middle; }
    .table-custom tfoot th { background-color: #f8f9fa; padding: 1rem; font-weight: 600; }
    .total-row { background-color: rgba(67, 97, 238, 0.1); color: var(--primary-color); font-size: 1.1rem; }
    .payment-form { background: white; border-radius: var(--border-radius); padding: 2rem; box-shadow: var(--box-shadow); }
    .form-select, .form-control { border-radius: 8px; padding: 0.75rem 1rem; border: 1px solid #ddd; transition: all 0.3s; }
    .form-select:focus, .form-control:focus { border-color: var(--accent-color); box-shadow: 0 0 0 0.25rem rgba(72, 149, 239, 0.25); }
    .btn-primary { background: linear-gradient(120deg, var(--primary-color), var(--accent-color)); border: none; border-radius: 8px; padding: 0.75rem 2rem; font-weight: 600; transition: all 0.3s; }
    .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 4px 15px rgba(67, 97, 238, 0.4); }
    .btn-secondary { border-radius: 8px; padding: 0.75rem 2rem; font-weight: 600; }
    .alert-custom { border-radius: var(--border-radius); border: none; box-shadow: var(--box-shadow); }
    .alert-danger { background: linear-gradient(120deg, #ff6b6b, #ee5d43); color: white; }
    .medicine-name { font-weight: 500; color: #333; }
    .price { color: #28a745; font-weight: 600; }
    .discount-badge { background-color: #ff6b6b; color: white; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem; }
    .payment-method-card { cursor: pointer; border: 2px solid #e9ecef; border-radius: var(--border-radius); padding: 1rem; margin-bottom: 1rem; transition: all 0.3s; }
    .payment-method-card:hover, .payment-method-card.selected { border-color: var(--primary-color); background-color: rgba(67, 97, 238, 0.05); }
    .payment-method-card i { font-size: 1.5rem; color: var(--primary-color); margin-right: 0.5rem; }
    @media (max-width: 768px) {
        .payment-form { padding: 1.5rem; }
        .btn-primary, .btn-secondary { width: 100%; margin-bottom: 0.5rem; }
        .d-flex.justify-content-between { flex-direction: column; }
    }
</style>
@endsection
