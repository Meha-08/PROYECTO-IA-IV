<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class AdminModulesSeeder extends Seeder
{
    public function run(): void
    {
        $existing = Product::whereNotNull('category')->distinct()->pluck('category');

        foreach ($existing as $name) {
            if (!Category::where('name', $name)->exists()) {
                Category::create(['name' => $name]);
            }
        }

        $defaults = [
            'site_name' => 'Contrive',
            'site_currency' => '$',
            'contact_email' => 'hello@contrive.com',
            'contact_phone' => '+ (238) 211 5236',
            'contact_address' => '121 King Street Melbourne, 3000, Australia',
            'free_shipping_threshold' => '100',
        ];

        foreach ($defaults as $key => $value) {
            if (!Setting::where('key', $key)->exists()) {
                Setting::create(['key' => $key, 'value' => $value]);
            }
        }
    }
}
