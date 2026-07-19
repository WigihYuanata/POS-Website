<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Support\Facades\Hash;

class EndToEndTest extends TestCase
{
    use RefreshDatabase; // Resets DB for this test

    public function test_full_application_flow()
    {
        // 1. Create a user
        $user = User::factory()->create([
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        // 2. Test Login
        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);
        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);

        // 3. Create Category
        $response = $this->actingAs($user)->post('/categories', [
            'name' => 'Test Category',
            'description' => 'Desc'
        ]);
        $response->assertRedirect('/categories');
        $this->assertDatabaseHas('categories', ['name' => 'Test Category']);
        $category = Category::first();

        // 4. Create Product
        $response = $this->actingAs($user)->post('/products', [
            'name' => 'Test Product',
            'category_id' => $category->id,
            'price' => 10000,
            'stock' => 50,
            'description' => 'Test desc'
        ]);
        $response->assertRedirect('/products');
        $this->assertDatabaseHas('products', ['name' => 'Test Product', 'stock' => 50]);
        $product = Product::first();

        // 5. Create Customer
        $response = $this->actingAs($user)->post('/customers', [
            'name' => 'John Doe',
            'phone' => '08123456789',
            'email' => 'john@test.com',
            'address' => 'Test Addr'
        ]);
        $response->assertRedirect('/customers');
        $this->assertDatabaseHas('customers', ['name' => 'John Doe']);
        $customer = Customer::first();

        // 6. POS Checkout
        $response = $this->actingAs($user)->postJson('/checkout', [
            'cart' => [
                [
                    'cartId' => (string) $product->id,
                    'quantity' => 2,
                    'price' => 10000
                ]
            ],
            'order_type' => 'Dine In',
            'payment_method' => 'Cash',
            'customer_id' => $customer->id
        ]);
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        // Verify stock deducted
        $product->refresh();
        $this->assertEquals(48, $product->stock); // 50 - 2

        // Verify transaction saved
        $this->assertDatabaseHas('transactions', [
            'total_amount' => 20000,
            'tax_amount' => 2000,
            'grand_total' => 22000,
            'order_type' => 'Dine In',
            'payment_method' => 'Cash',
            'customer_id' => $customer->id,
        ]);
        $transaction = Transaction::first();

        // Verify transaction items
        $this->assertDatabaseHas('transaction_items', [
            'transaction_id' => $transaction->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 10000,
            'subtotal' => 20000
        ]);

        // 8. Test delete transaction with valid password
        $response = $this->actingAs($user)->delete("/transactions/history", [
            'password' => 'password',
            'month' => date('m'),
            'year' => date('Y')
        ]);
        $response->assertRedirect(); // should redirect with success
        $this->assertDatabaseMissing('transactions', ['id' => $transaction->id]);
        
        // 9. Now we CAN delete the product
        $response = $this->actingAs($user)->delete("/products/{$product->id}");
        $response->assertRedirect();
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}
