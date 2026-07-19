<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Display a listing of the transactions.
     */
    public function index(Request $request)
    {
        $query = Transaction::with(['user', 'customer']);

        // 1. Search Logic
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                // Search Invoice ID (e.g., #00001 -> 1)
                $cleanSearch = ltrim($search, '#0');
                if (is_numeric($cleanSearch) && $cleanSearch > 0) {
                    $q->orWhere('id', $cleanSearch);
                }
                
                // Search Customer Name
                $q->orWhereHas('customer', function ($cq) use ($search) {
                    $cq->where('name', 'like', "%{$search}%");
                });
                
                // Search Cashier/User Name
                $q->orWhereHas('user', function ($uq) use ($search) {
                    $uq->where('name', 'like', "%{$search}%");
                });
                
                // Search Product Name inside items
                $q->orWhereHas('items.product', function ($pq) use ($search) {
                    $pq->where('name', 'like', "%{$search}%");
                });
            });
        }

        // 2. Date Filtering Logic
        $dateFilter = $request->input('date_filter');
        
        if ($dateFilter === 'today') {
            $query->whereDate('created_at', \Carbon\Carbon::today());
        } elseif ($dateFilter === 'last_7_days') {
            $query->where('created_at', '>=', \Carbon\Carbon::today()->subDays(7));
        } elseif ($dateFilter === 'this_month') {
            $query->whereMonth('created_at', \Carbon\Carbon::now()->month)
                  ->whereYear('created_at', \Carbon\Carbon::now()->year);
        } elseif ($dateFilter === 'custom') {
            if ($start = $request->input('start_date')) {
                $query->whereDate('created_at', '>=', $start);
            }
            if ($end = $request->input('end_date')) {
                $query->whereDate('created_at', '<=', $end);
            }
        } elseif ($dateFilter === 'month_year') {
            if ($month = $request->input('month')) {
                $query->whereMonth('created_at', $month);
            }
            if ($year = $request->input('year')) {
                $query->whereYear('created_at', $year);
            }
        }

        $transactions = $query->orderBy('created_at', 'desc')->paginate(10)->appends($request->query());
            
        return view('transactions.index', compact('transactions'));
    }

    /**
     * Display the specified transaction.
     */
    public function show(Transaction $transaction)
    {
        $transaction->load(['items.product', 'user', 'customer']);
        return view('transactions.show', compact('transaction'));
    }

    /**
     * Delete entire transaction history with password validation.
     */
    public function destroyHistory(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        if (!\Illuminate\Support\Facades\Hash::check($request->password, auth()->user()->password)) {
            return redirect()->back()->withErrors(['password' => 'Kata sandi yang Anda masukkan salah.'])->withInput();
        }

        // Delete all transactions (DB transaction used for safety to ensure items cascade properly depending on DB setup)
        \Illuminate\Support\Facades\DB::transaction(function () {
            // Delete items first if cascade isn't configured, though our migration has cascadeOnDelete()
            \App\Models\TransactionItem::query()->delete();
            \App\Models\Transaction::query()->delete();
        });

        return redirect()->route('transactions.index')->with('success', 'Seluruh riwayat transaksi berhasil dihapus.');
    }
}
