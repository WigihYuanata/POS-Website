<?php

namespace App\Services\Pos;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CheckoutService
{
    /**
     * Process checkout: create transaction, items, and deduct stock.
     *
     * @param array $cartData
     * @param string $orderType
     * @param string $paymentMethod
     * @param int $userId
     * @param int|null $customerId
     * @return Transaction|null
     * @throws \Exception
     */
    public function processCheckout(array $cartData, string $orderType, string $paymentMethod, int $userId, ?int $customerId = null): ?Transaction
    {
        return DB::transaction(function () use ($cartData, $orderType, $paymentMethod, $userId, $customerId) {
            $totalAmount = 0;
            
            foreach ($cartData as $item) {
                $totalAmount += ($item['price'] * $item['quantity']);
            }
            
            $taxAmount = $totalAmount * 0.10; // 10% tax assumption from UI
            $grandTotal = $totalAmount + $taxAmount;

            $transaction = Transaction::create([
                'user_id' => $userId,
                'customer_id' => $customerId,
                'total_amount' => $totalAmount,
                'tax_amount' => $taxAmount,
                'grand_total' => $grandTotal,
                'order_type' => $orderType,
                'payment_method' => $paymentMethod,
            ]);

            foreach ($cartData as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['cartId']);
                
                if ($product->stock < $item['quantity']) {
                    throw new \InvalidArgumentException(__('pos.stock_insufficient', ['name' => $product->name]));
                }
                
                $product->stock -= $item['quantity'];
                $product->save();

                $subtotal = $item['price'] * $item['quantity'];

                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'], // price at checkout time
                    'subtotal' => $subtotal,
                ]);
            }

            return $transaction;
        });
    }
}
