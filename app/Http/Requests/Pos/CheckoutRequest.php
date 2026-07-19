<?php

namespace App\Http\Requests\Pos;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Product;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // We can let the controller middleware or policy handle auth
    }

    public function rules(): array
    {
        return [
            'cart' => 'required|array|min:1',
            'cart.*.cartId' => 'required|exists:products,id',
            'cart.*.quantity' => 'required|integer|min:1',
            'cart.*.price' => 'required|numeric|min:0',
            'order_type' => 'nullable|string|in:Dine In,Takeaway,Delivery',
            'payment_method' => 'required|string|in:Cash,QRIS',
            'customer_id' => 'nullable|exists:customers,id',
        ];
    }

    /**
     * Custom hook to validate stock after basic validation passes.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $cart = $this->input('cart', []);
            
            // Collect all product IDs to query them at once
            $productIds = collect($cart)->pluck('cartId')->toArray();
            $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

            foreach ($cart as $index => $item) {
                $productId = $item['cartId'] ?? null;
                $quantity = $item['quantity'] ?? 0;

                if ($productId && isset($products[$productId])) {
                    $product = $products[$productId];
                    if ($product->stock < $quantity) {
                        $validator->errors()->add("cart.{$index}.quantity", "Insufficient stock for {$product->name}. Only {$product->stock} left.");
                    }
                }
            }
        });
    }
}
