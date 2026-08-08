<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductContact;
use App\Models\SellerNotification;
use Illuminate\Database\Seeder;

class SellerNotificationSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::with('contacts')->take(3)->get();

        foreach ($products as $product) {
            $contact = $product->contacts->first();
            if (!$contact) continue;

            SellerNotification::create([
                'user_id' => null,
                'product_id' => $product->id,
                'product_contact_id' => $contact->id,
                'message' => 'Estoy interesado en este producto. ¿Todavía está disponible?',
                'status' => 'pending',
            ]);

            SellerNotification::create([
                'user_id' => null,
                'product_id' => $product->id,
                'product_contact_id' => $contact->id,
                'message' => '¿Cuál es el mejor precio que me pueden ofrecer?',
                'status' => 'sent',
            ]);
        }
    }
}
