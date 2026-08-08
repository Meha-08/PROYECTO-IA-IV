<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected array $renames = [
        'users' => 'clientes',
        'products' => 'productos',
        'product_contacts' => 'contactos',
        'cart' => 'carrito',
        'seller_notifications' => 'notificaciones',
        'categories' => 'categorias',
        'coupons' => 'cupones',
        'reviews' => 'resenas',
        'blog_posts' => 'blog_articulos',
        'settings' => 'configuraciones',
        'orders' => 'pedidos',
        'order_items' => 'items_pedido',
    ];

    public function up(): void
    {
        foreach ($this->renames as $old => $new) {
            if (Schema::hasTable($old) && ! Schema::hasTable($new)) {
                Schema::rename($old, $new);
            }
        }
    }

    public function down(): void
    {
        foreach ($this->renames as $old => $new) {
            if (Schema::hasTable($new) && ! Schema::hasTable($old)) {
                Schema::rename($new, $old);
            }
        }
    }
};
