<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $coffeeCategory = Category::where('name', 'Coffee')->first();

        $products = [
            [
                'category_id' => $coffeeCategory->id,
                'name' => 'Cappuccino',
                'description' => 'The combination of coffee, milk, and palm sugar makes this drink have a delicious taste.',
                'price' => 25000,
                'stock' => 100,
                'image' => 'https://images.unsplash.com/photo-1572442388796-11668a67e53d?ixlib=rb-1.2.1&auto=format&fit=crop&w=150&q=80',
            ],
            [
                'category_id' => $coffeeCategory->id,
                'name' => 'Coffee Latte',
                'description' => 'This coffee latte or coffee latte is one of the popular types of milk coffee.',
                'price' => 30000,
                'stock' => 100,
                'image' => 'https://images.unsplash.com/photo-1593443320739-77f74939d0da?ixlib=rb-1.2.1&auto=format&fit=crop&w=150&q=80',
            ],
            [
                'category_id' => $coffeeCategory->id,
                'name' => 'Americano',
                'description' => 'Americano coffee is espresso drinks combined with hot water.',
                'price' => 22000,
                'stock' => 100,
                'image' => 'https://images.unsplash.com/photo-1551030173-122aabc4489c?ixlib=rb-1.2.1&auto=format&fit=crop&w=150&q=80',
            ],
            [
                'category_id' => $coffeeCategory->id,
                'name' => 'V60',
                'description' => 'The V60 technique is one of the most used techniques by barista.',
                'price' => 28000,
                'stock' => 100,
                'image' => 'https://images.unsplash.com/photo-1579992357154-faf4bde95b3d?ixlib=rb-1.2.1&auto=format&fit=crop&w=150&q=80',
            ],
        ];

        foreach ($products as $prod) {
            Product::create($prod);
        }
    }
}
