<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Medicine;
use App\Models\Transaction;
use App\Models\Setting;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /** Daftar order user (keranjang) */
    public function index(Request $request)
    {
        $invoice = $request->invoice;

        if (auth()->user()->role === 'admin') {
            $query = Order::with(['medicine', 'user', 'transaction'])
                ->orderBy('created_at', 'desc');

            if ($invoice) {
                $query->whereHas('transaction', function($q) use ($invoice) {
                    $q->where('invoice_number', $invoice);
                });
            }

            $orders = $query->get();
        } else {
            $query = Order::with('medicine', 'transaction')
                ->where('user_id', auth()->id());

            if ($invoice) {
                $query->whereHas('transaction', function($q) use ($invoice) {
                    $q->where('invoice_number', $invoice);
                });
            } else {
                $query->where(function($q) {
                    $q->whereNull('transaction_id')
                    ->orWhereHas('transaction', function($q2) {
                        $q2->where('status', 'pending');
                    });
                });
            }

            $orders = $query->orderBy('created_at', 'desc')->get();
        }

        return view('orders.index', compact('orders'));
    }

    /** Form tambah order */
    public function create()
    {
        $medicines = Medicine::all();
        return view('orders.create', compact('medicines'));
    }

    /** Simpan order baru */
    public function store(Request $request)
    {
        $medicine = Medicine::findOrFail($request->medicine_id);

        // Validasi stok
        if ($request->quantity > $medicine->stock) {
            return redirect()->back()->with('error', 'Insufficient stock of drugs.');
        }

        // Ambil transaksi pending user jika ada
        $transaction = Transaction::where('user_id', auth()->id())
            ->where('status', 'pending')
            ->latest()
            ->first();

        // Jika tidak ada transaksi pending, buat transaksi baru dengan nomor order otomatis
        if (!$transaction) {
            $transaction = Transaction::create([
                'user_id'        => auth()->id(),
                'invoice_number' => 'INV-' . date('YmdHis'), // No Order otomatis
                'transaction_date' => now(),
                'status'         => 'pending',
                'subtotal'       => 0,
                'discount_percent' => 0,
                'discount_amount' => 0,
                'total_price'    => 0,
                'amount_paid'    => 0,
                'change'         => 0,
            ]);
        }

        // Cek order yang sama
        $order = Order::where('user_id', auth()->id())
            ->where('medicine_id', $medicine->id)
            ->where('transaction_id', $transaction->id)
            ->first();

        // Gabungkan atau buat order baru
        if ($order) {
            $newQuantity = $order->quantity + $request->quantity;

            if ($newQuantity > $medicine->stock) {
                return redirect()->back()->with('error', 'Total order quantity exceeds available stock (' . $medicine->stock . ').');
            }

            $order->quantity = $newQuantity;
            $order->total_price = $newQuantity * $medicine->price;
            $order->save();
        } else {
            Order::create([
                'user_id'        => auth()->id(),
                'medicine_id'    => $medicine->id,
                'quantity'       => $request->quantity,
                'price_each'     => $medicine->price,
                'total_price'    => $request->quantity * $medicine->price,
                'transaction_id' => $transaction->id, // assign ke transaksi
                'order_number' => 'ORD-' . rand(1000, 9999) . date('Y'),
            ]);
        }

        return redirect()->route('orders.index')->with('success', 'Order added successfully.');
    }

    /** Form edit order */
    public function edit(Order $order)
    {
        $medicines = Medicine::all();
        return view('orders.edit', compact('order', 'medicines'));
    }

    /** Update order */
    public function update(Request $request, Order $order)
    {
        $medicine = Medicine::findOrFail($request->medicine_id);

        // Validasi stok
        if ($request->quantity > $medicine->stock) {
            return redirect()->back()->with('error', 'The quantity requested exceeds the available stock. (' . $medicine->stock . ').');
        }

        $order->update([
            'medicine_id' => $medicine->id,
            'quantity'    => $request->quantity,
            'price_each'  => $medicine->price,
            'total_price' => $request->quantity * $medicine->price,
        ]);

        return redirect()->route('orders.index')->with('success', 'Order updated successfully.');
    }

    /** Hapus order */
    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Order successfully deleted.');
    }

    /** Checkout: buat transaksi pending */
    public function checkout()
    {
        // Ambil transaksi pending user jika ada
        $transaction = Transaction::where('user_id', auth()->id())
            ->where('status', 'pending')
            ->latest()
            ->first();

        if (!$transaction) {
            // Ambil semua order tanpa transaksi
            $newOrders = Order::where('user_id', auth()->id())
                ->whereNull('transaction_id')
                ->get();

            if ($newOrders->isEmpty()) {
                return redirect()->route('orders.index')->with('error', 'Empty basket.');
            }

            // Buat transaksi baru
            $subtotal = $newOrders->sum('total_price');
            $discountPercent = $subtotal >= 50000 ? 10 : 0;
            $discountAmount = ($subtotal * $discountPercent) / 100;
            $total = $subtotal - $discountAmount;

            $transaction = Transaction::create([
                'invoice_number'   => 'INV-' . time(),
                'transaction_date' => now(),
                'user_id'          => auth()->id(),
                'subtotal'         => $subtotal,
                'discount_percent' => $discountPercent,
                'discount_amount'  => $discountAmount,
                'total_price'      => $total,
                'payment_method'   => null,
                'amount_paid'      => 0,
                'change'           => 0,
                'status'           => 'pending',
            ]);
        }

        // Ambil semua order user di transaksi pending (gabungan baru juga)
        $allOrders = Order::where('user_id', auth()->id())
            ->where('transaction_id', $transaction->id)
            ->get();

        // Jika ada order tanpa transaction_id (misal baru ditambahkan), assign ke transaksi
        $newOrders = Order::where('user_id', auth()->id())
            ->whereNull('transaction_id')
            ->get();

        foreach ($newOrders as $order) {
            $order->transaction_id = $transaction->id;
            $order->save();
        }

        // Hitung ulang subtotal, diskon, total
        $allOrders = $transaction->orders; // ambil ulang setelah assign
        $subtotal = $allOrders->sum('total_price');
        $discountPercent = $subtotal >= 50000 ? 10 : 0;
        $discountAmount = ($subtotal * $discountPercent) / 100;

        $transaction->subtotal = $subtotal;
        $transaction->discount_percent = $discountPercent;
        $transaction->discount_amount = $discountAmount;
        $transaction->total_price = $subtotal - $discountAmount;
        $transaction->save();

        return redirect()->route('orders.payment', [
            'transaction_id'   => $transaction->id,
            'discountPercent'  => $transaction->discount_percent,
            'subtotal'         => $transaction->subtotal,
        ]);
    }


    /** Form pembayaran */
    public function payment(Request $request)
    {
        $transactionId = $request->query('transaction_id');

        $transaction = Transaction::with('orders.medicine')
            ->where('id', $transactionId)
            ->where('user_id', auth()->id())
            ->first();

        if (!$transaction) {
            return redirect()->route('orders.index')->with('error', 'No transaction.');
        }

        return view('orders.payment', [
            'transaction' => $transaction,
            'orders' => $transaction->orders,
            'subtotal' => $transaction->subtotal,
            'discountPercent' => $transaction->discount_percent,
            'discountAmount' => $transaction->discount_amount,
            'total' => $transaction->total_price,
        ]);
    }

    /** Proses pembayaran */
    public function processPayment(Request $request)
    {
        $request->validate([
            'transaction_id' => 'required|exists:transactions,id',
            'payment_method' => 'required|string',
            'amount_paid' => 'required_if:payment_method,cash|numeric|min:0',
        ]);

        // Ambil transaksi dari database
        $transaction = Transaction::with('orders.medicine')->findOrFail($request->transaction_id);

        $total = $transaction->total_price;

        if ($request->payment_method === 'cash') {
            if ($request->amount_paid < $total) {
                return back()->with('error', 'The money paid is less.');
            }
            $transaction->change = $request->amount_paid - $total;
            $transaction->amount_paid = $request->amount_paid;
        } else {
            $transaction->amount_paid = $total;
            $transaction->change = 0;
        }

        $transaction->payment_method = $request->payment_method;
        $transaction->status = 'paid';
        $transaction->save();

        // Kurangi stok medicine
        foreach ($transaction->orders as $order) {
            $medicine = $order->medicine;
            $medicine->stock -= $order->quantity;
            $medicine->save();
        }

        return redirect()->route('orders.receipt', ['transaction_id' => $transaction->id])
                        ->with('success', 'Payment successful!');
    }

    /** Preview struk */
    public function receipt(Request $request)
    {
        $transactionId = $request->query('transaction_id');

        $transaction = Transaction::with('orders.medicine')
            ->where('id', $transactionId)
            ->where('user_id', auth()->id())
            ->first();

        if (!$transaction) {
            return redirect()->route('orders.index')->with('error', 'No transaction.');
        }

        $setting = Setting::latest()->first(); // Ambil setting terbaru

        return view('orders.receipt', [
            'transaction' => $transaction,
            'orders' => $transaction->orders,
            'subtotal' => $transaction->subtotal,
            'discountPercent' => $transaction->discount_percent,
            'discountAmount' => $transaction->discount_amount,
            'total' => $transaction->total_price,
            'amountPaid' => $transaction->amount_paid,
            'change' => $transaction->change,
            'setting' => $setting,
        ]);
    }

    /** Cetak struk */
    public function printReceipt(Request $request)
    {
        $transactionId = $request->query('transaction_id');

        $transaction = Transaction::with('orders.medicine')
            ->where('id', $transactionId)
            ->where('user_id', auth()->id())
            ->first();

        if (!$transaction) {
            return redirect()->route('orders.index')->with('error', 'No transaction.');
        }

        return redirect()->route('orders.index', ['transaction_id' => $transaction->id])->with('print', true);
    }

    /** History pembayaran */
    public function history()
    {
        $query = Transaction::with('orders.medicine', 'user');

        if (auth()->user()->role === 'user') {
            $query->where('user_id', auth()->id());
        }

        $transactions = $query->latest()->paginate(5);

        return view('orders.history', compact('transactions'));
    }

    /** Hapus history pembayaran */
    public function destroyTransaction(Transaction $transaction)
    {
        // Hanya admin atau pemilik transaksi yang bisa menghapus
        if(auth()->user()->role !== 'admin' && $transaction->user_id !== auth()->id()) {
            return redirect()->route('orders.history')->with('error', 'Akses ditolak.');
        }

        // Kembalikan stok obat jika transaksi sudah dibayar
        if($transaction->status === 'paid') {
            foreach($transaction->orders as $order) {
                $order->medicine->stock += $order->quantity;
                $order->medicine->save();
            }
        }

        // Hapus semua order terkait transaksi
        $transaction->orders()->delete();

        // Hapus transaksi
        $transaction->delete();

        return redirect()->route('orders.history')->with('success', 'History pembayaran berhasil dihapus.');
    }
}
