@extends('layouts.app')

@section('content')
<div class="receipt-container" style="font-family: 'Roboto', sans-serif; background-color: #f8f9fa; padding: 20px;">
    <div id="print-area" style="max-width: 400px; margin: 0 auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
        <div style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); color: white; padding: 20px; text-align: center;">
            <div style="font-size: 24px; font-weight: 700; margin-bottom: 5px;">{{ $setting->pharmacy_name ?? 'Pharmacy Name Not Set' }}</div>
            <div style="font-size: 12px; opacity: 0.9;">License No: {{ $setting->license_no ?? 'Not Set' }}</div>
            <div style="font-size: 12px; opacity: 0.9;">{{ $setting->address ?? 'Address Not Set' }}</div>
            <div style="font-size: 12px; opacity: 0.9;">Phone: {{ $setting->phone ?? '-' }}</div>
            <div style="margin-top: 10px; font-size: 14px; font-weight: 600;">PURCHASE TRANSACTION</div>
        </div>

        <div style="padding: 15px 20px; border-bottom: 1px dashed #e0e0e0;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 5px; font-size: 12px;">
                <span style="color: #6c757d;">No. Invoice:</span>
                <span style="font-weight: 600;">{{ $transaction->invoice_number ?? 'Pending' }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 5px; font-size: 12px;">
                <span style="color: #6c757d;">Date:</span>
                <span style="font-weight: 600;">
                    {{ $transaction->transaction_date ? \Carbon\Carbon::parse($transaction->transaction_date)->format('d M Y H:i') : '15 Aug 2025 03:45' }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; font-size: 12px;">
                <span style="color: #6c757d;">Buyer:</span>
                <span style="font-weight: 600;">{{ Auth::user()->name }}</span>
            </div>
        </div>

        <div style="padding: 0 20px;">
            <table style="width: 100%; border-collapse: collapse; font-size: 13px; margin: 15px 0;">
                <thead>
                    <tr style="border-bottom: 1px solid #e0e0e0;">
                        <th style="text-align: left; padding: 8px 0; color: #6c757d; font-weight: 500;">NAME MEDICINE</th>
                        <th style="text-align: center; padding: 8px 0; color: #6c757d; font-weight: 500;">QUANTITY</th>
                        <th style="text-align: right; padding: 8px 0; color: #6c757d; font-weight: 500;">PRICE</th>
                        <th style="text-align: right; padding: 8px 0; color: #6c757d; font-weight: 500;">TOTAL</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr style="border-bottom: 1px dashed #f0f0f0;">
                        <td style="text-align: left; padding: 10px 0; font-weight: 500;">{{ $order->medicine->name ?? 'bodrex' }}</td>
                        <td style="text-align: center; padding: 10px 0;">{{ $order->quantity ?? '5' }}</td>
                        <td style="text-align: right; padding: 10px 0;">Rp {{ number_format($order->price_each ?? 2500,0,',','.') }}</td>
                        <td style="text-align: right; padding: 10px 0; font-weight: 600;">Rp {{ number_format($order->total_price ?? 12500,0,',','.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="padding: 15px 20px; background-color: #f9f9f9; border-top: 1px dashed #e0e0e0; border-bottom: 1px dashed #e0e0e0;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                <span style="font-size: 13px; color: #6c757d;">Subtotal:</span>
                <span style="font-size: 13px; font-weight: 600;">Rp {{ number_format($subtotal,0,',','.') }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                <span style="font-size: 13px; color: #6c757d;">Discount ({{ $discountPercent ?? 0 }}%):</span>
                <span style="font-size: 13px; font-weight: 600; color: #e74a3b;">- Rp {{ number_format($discountAmount ?? 0,0,',','.') }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; font-size: 14px;">
                <span style="font-weight: 700; color: #4e73df;">TOTAL:</span>
                <span style="font-weight: 700; color: #4e73df;">Rp {{ number_format($total ?? 12500,0,',','.') }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                <span style="font-size: 13px; color: #6c757d;">Money Paid:</span>
                <span style="font-size: 13px; font-weight: 600;">Rp {{ number_format($amountPaid ?? 0,0,',','.') }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                <span style="font-size: 13px; color: #6c757d;">Refund:</span>
                <span style="font-size: 13px; font-weight: 600;">Rp {{ number_format($change ?? 0,0,',','.') }}</span>
            </div>
        </div>
        <div style="padding: 15px 20px; text-align: center; font-size: 11px; color: #6c757d;">
            <div style="margin-bottom: 10px;">Thank you for shopping at Apotek Sehat</div>
            <div>Goods that have been purchased cannot be exchanged/returned</div>
            <div style="margin-top: 15px; font-weight: 500;">~ Get well soon ~</div>
        </div>
    </div>

    <div style="text-align: center; margin-top: 25px;" class="d-print-none">
        <a href="{{ request('from') === 'history' ? route('orders.history') : route('orders.index', ['transaction_id' => $transaction->id]) }}">
            <button style="font-size:14px; padding:8px 20px; border-radius:5px; background-color:#6c757d; color:white; border:none; cursor:pointer; margin-right:10px; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
                Back
            </button>
        </a>

        <button onclick="printReceipt()" style="font-size:14px; padding:8px 20px; border-radius:5px; background-color:#4e73df; color:white; border:none; cursor:pointer; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
            <i class="fas fa-print"></i> Print Receipt
        </button>
    </div>
</div>

<style>
    @media print {
        body {
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
        }
        body * {
            visibility: hidden;
        }
        #print-area, #print-area * {
            visibility: visible;
        }
        #print-area {
            position: static;
            left: 0;
            top: 0;
            width: 80mm;
            max-width: 80mm;
            margin: 0 auto;
            padding: 0;
            box-shadow: none;
            border-radius: 0;
        }
        .d-print-none {
            display: none !important;
        }
        @page {
            size: 80mm auto;
            margin: 0mm;
        }
    }
</style>

<script>
function printReceipt() {
    window.print();
}
</script>

<form id="print-form" method="POST" action="{{ route('orders.printReceipt') }}" style="display: none;">
    @csrf
</form>
@endsection