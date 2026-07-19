<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TransactionController extends Controller
{
    /**
     * Display a listing of the transactions.
     */
    public function index(Request $request)
    {
        $query = Transaction::with(['user', 'customer']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $cleanSearch = ltrim($search, '#0');
                if (is_numeric($cleanSearch) && $cleanSearch > 0) {
                    $q->orWhere('id', $cleanSearch);
                }
                $q->orWhereHas('customer', function ($cq) use ($search) {
                    $cq->where('name', 'like', "%{$search}%");
                });
                $q->orWhereHas('user', function ($uq) use ($search) {
                    $uq->where('name', 'like', "%{$search}%");
                });
                $q->orWhereHas('items.product', function ($pq) use ($search) {
                    $pq->where('name', 'like', "%{$search}%");
                });
            });
        }

        $dateFilter = $request->input('date_filter');
        
        if ($dateFilter === 'today') {
            $query->whereDate('created_at', \Carbon\Carbon::today());
        } elseif ($dateFilter === 'yesterday') {
            $query->whereDate('created_at', \Carbon\Carbon::yesterday());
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

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $sort = $request->input('sort', 'newest');
        if ($sort === 'newest') {
            $query->orderBy('created_at', 'desc');
        } elseif ($sort === 'oldest') {
            $query->orderBy('created_at', 'asc');
        } elseif ($sort === 'highest') {
            $query->orderBy('grand_total', 'desc');
        } elseif ($sort === 'lowest') {
            $query->orderBy('grand_total', 'asc');
        }

        $transactions = $query->paginate(10)->appends($request->query());
            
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
     * Duplicate transaction items to cart.
     */
    public function duplicate(Transaction $transaction)
    {
        $transaction->load('items.product');
        $cart = [];
        foreach ($transaction->items as $item) {
            if ($item->product) {
                $cart[] = [
                    'id' => $item->product->id,
                    'name' => $item->product->name,
                    'price' => $item->price,
                    'quantity' => $item->quantity,
                    'stock' => $item->product->stock,
                    'cartId' => $item->product->id
                ];
            }
        }
        
        session()->flash('duplicate_cart', $cart);
        if ($transaction->customer_id) {
            session()->flash('duplicate_customer_id', $transaction->customer_id);
        }
        session()->flash('duplicate_order_type', $transaction->order_type);

        return redirect()->route('pos.index')->with('success', __('transaction.duplicate_success'));
    }

    /**
     * Void the transaction.
     */
    public function void(Transaction $transaction)
    {
        if (!in_array($transaction->status, ['Paid', 'Completed'])) {
            return back()->withErrors(['error' => __('transaction.invalid_status')]);
        }

        DB::transaction(function () use ($transaction) {
            foreach ($transaction->items as $item) {
                if ($item->product) {
                    $item->product->increment('stock', $item->quantity);
                }
            }
            $transaction->update(['status' => 'Voided']);
        });

        return back()->with('success', __('transaction.void_success'));
    }

    /**
     * Refund the transaction.
     */
    public function refund(Transaction $transaction)
    {
        if (!in_array($transaction->status, ['Paid', 'Completed'])) {
            return back()->withErrors(['error' => __('transaction.invalid_status')]);
        }

        DB::transaction(function () use ($transaction) {
            foreach ($transaction->items as $item) {
                if ($item->product) {
                    $item->product->increment('stock', $item->quantity);
                }
            }
            $transaction->update(['status' => 'Refunded']);
        });

        return back()->with('success', __('transaction.refund_success'));
    }

    /**
     * Delete a specific transaction (Only Draft/Pending).
     */
    public function destroy(Request $request, Transaction $transaction)
    {
        if (!in_array($transaction->status, ['Draft', 'Pending'])) {
            return back()->withErrors(['error' => __('transaction.delete_invalid_status')]);
        }

        $request->validate([
            'password' => 'required|string',
        ]);

        if (!Hash::check($request->password, auth()->user()->password)) {
            return back()->withErrors(['password' => __('transaction.password_incorrect')]);
        }

        DB::transaction(function () use ($transaction) {
            $transaction->items()->delete();
            $transaction->delete();
        });

        return redirect()->route('transactions.index')->with('success', __('transaction.delete_success'));
    }

}
