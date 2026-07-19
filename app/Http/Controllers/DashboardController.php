<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $revenueToday = Transaction::whereDate('created_at', $today)->sum('grand_total');
        $totalRevenue = Transaction::sum('grand_total');
        $transactionsToday = Transaction::whereDate('created_at', $today)->count();
        $totalTransactions = Transaction::count();

        $recentTransactions = Transaction::with('user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $paymentMethods = Transaction::select('payment_method', DB::raw('count(*) as count'), DB::raw('sum(grand_total) as total'))
            ->groupBy('payment_method')
            ->get();

        $orderTypes = Transaction::select('order_type', DB::raw('count(*) as count'))
            ->groupBy('order_type')
            ->get();

        $topProducts = TransactionItem::with('product')
            ->select('product_id', DB::raw('sum(quantity) as total_sold'), DB::raw('sum(subtotal) as total_revenue'))
            ->groupBy('product_id')
            ->orderBy('total_sold', 'desc')
            ->take(5)
            ->get();

        $lowStockProducts = Product::where('stock', '<=', 5)->get();

        return view('dashboard', compact(
            'revenueToday',
            'totalRevenue',
            'transactionsToday',
            'totalTransactions',
            'recentTransactions',
            'paymentMethods',
            'orderTypes',
            'topProducts',
            'lowStockProducts'
        ));
    }
}
