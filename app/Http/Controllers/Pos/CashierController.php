<?php

namespace App\Http\Controllers\Pos;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Customer;
use App\Http\Requests\Pos\CheckoutRequest;
use App\Services\Pos\CheckoutService;
use Illuminate\Support\Facades\Log;

class CashierController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $products = Product::all();
        $customers = Customer::orderBy('name')->get();
        return view('pos.index', compact('categories', 'products', 'customers'));
    }

    public function checkout(CheckoutRequest $request, CheckoutService $service)
    {
        try {
            $userId = auth()->id() ?? 1; 
            
            $validated = $request->validated();
            
            $transaction = $service->processCheckout(
                $validated['cart'],
                $validated['order_type'] ?? 'Dine In',
                $validated['payment_method'] ?? 'Cash',
                $userId,
                $validated['customer_id'] ?? null
            );

            return response()->json([
                'success' => true,
                'message' => 'Checkout berhasil',
                'transaction_id' => $transaction->id
            ]);

        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Checkout Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Checkout gagal. Silakan coba lagi.'
            ], 500);
        }
    }

    public function receipt($id)
    {
        $transaction = \App\Models\Transaction::with(['items.product', 'user', 'customer'])->findOrFail($id);
        
        return view('receipt.index', compact('transaction'));
    }
}
