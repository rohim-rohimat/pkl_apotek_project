@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Detail Order</h2>

    <div class="card">
        <div class="card-body">
            <p><strong>Nama Obat:</strong> {{ optional($order->medicine)->name ?? '-' }}</p>
            <p><strong>Jumlah:</strong> {{ $order->quantity }}</p>
            <p><strong>Harga Satuan:</strong> Rp{{ number_format(optional($order->medicine)->price ?? 0, 0, ',', '.') }}</p>
            <p><strong>Total Harga:</strong> Rp{{ number_format($order->total_price, 0, ',', '.') }}</p>
        </div>
    </div>

    <a href="{{ route('orders.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
@endsection
