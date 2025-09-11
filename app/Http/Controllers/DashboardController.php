<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Order;
use App\Models\Transaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        // Data ringkas untuk dashboard
        $totalMedicines = Medicine::count();
        $totalOrders   = Order::count();

        // Data laporan (khusus admin)
        $salesData    = collect([]);
        $transactions = collect([]);
        $startDateForm = null;
        $endDateForm   = null;

        if (auth()->user()->role === 'admin') {
            $outstandingOrders   = Order::whereHas('transaction', function($q) {
                $q->where('status', 'pending');
            })->count();
            $startDate = $request->start_date
                ? $request->start_date . ' 00:00:00'
                : now()->startOfMonth()->startOfDay()->toDateTimeString();

            $endDate = $request->end_date
                ? $request->end_date . ' 23:59:59'
                : now()->endOfMonth()->endOfDay()->toDateTimeString();

            $salesData = Transaction::selectRaw('DATE(transaction_date) as date, SUM(total_price) as total')
                ->whereBetween('transaction_date', [$startDate, $endDate])
                ->groupBy('date')
                ->orderBy('date', 'asc')
                ->get();

            $transactions = Transaction::whereBetween('transaction_date', [$startDate, $endDate])
                ->orderBy('transaction_date', 'desc')
                ->get();

            $startDateForm = substr($startDate, 0, 10);
            $endDateForm   = substr($endDate, 0, 10);
        }

        return view('dashboard', [
            'salesData'     => $salesData,
            'transactions'  => $transactions,
            'startDate'     => $startDateForm,
            'endDate'       => $endDateForm,
            'totalMedicines'=> $totalMedicines,
            'totalOrders'  => $totalOrders,
            'outstandingOrders'   => $outstandingOrders ?? 0,
        ]);
    }
}
