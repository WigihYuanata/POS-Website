<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            ['key' => 'store_name', 'value' => 'My POS Store'],
            ['key' => 'store_address', 'value' => '123 Main Street, City'],
            ['key' => 'store_phone', 'value' => '081234567890'],
            ['key' => 'receipt_footer', 'value' => 'Thank you for your visit!'],
            ['key' => 'tax_rate', 'value' => '10'],
        ];

        foreach ($settings as $setting) {
            \App\Models\Setting::updateOrCreate(
                ['key' => $setting['key']],
                ['value' => $setting['value']]
            );
        }
    }
}
