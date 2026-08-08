<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('items')->withCount('items');

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        $orders = $query->latest()->paginate(12)->withQueryString();

        $stats = [
            'total' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'completed' => Order::where('status', 'completed')->count(),
            'revenue' => Order::where('status', '!=', 'cancelled')->sum('total_price'),
        ];

        $statusLabels = Order::statusLabels();

        return view('admin.orders.index', compact('orders', 'stats', 'statusLabels'));
    }

    public function create()
    {
        $products = Product::orderBy('title')->get(['id', 'title', 'price', 'discount_price']);
        return view('admin.orders.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:150',
            'customer_phone' => 'required|string|max:30',
            'customer_address' => 'nullable|string|max:255',
            'status' => 'required|in:pending,processing,completed,cancelled',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:productos,id',
            'items.*.quantity' => 'required|integer|min:1|max:99',
        ]);

        $subtotal = 0;
        $orderItems = [];

        foreach ($validated['items'] as $row) {
            $product = Product::findOrFail($row['product_id']);
            $price = $product->discount_price ?? $product->price;
            $lineTotal = round($price * $row['quantity'], 2);
            $subtotal += $lineTotal;
            $orderItems[] = [
                'product_id' => $product->id,
                'product_title' => $product->title,
                'quantity' => $row['quantity'],
                'unit_price' => $price,
                'total_price' => $lineTotal,
            ];
        }

        $order = Order::create([
            'order_number' => 'ORD-' . date('ymd') . '-' . strtoupper(Str::random(5)),
            'user_id' => auth()->id(),
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'customer_address' => $validated['customer_address'] ?? null,
            'status' => $validated['status'],
            'subtotal' => $subtotal,
            'discount' => 0,
            'total_price' => $subtotal,
        ]);

        foreach ($orderItems as $item) {
            $order->items()->create($item);
        }

        return redirect()->route('orders.index')->with('success', 'Pedido #' . $order->order_number . ' creado correctamente.');
    }

    public function show(Order $order)
    {
        $order->load('items.product', 'coupon', 'user');
        $statusLabels = Order::statusLabels();
        return view('admin.orders.show', compact('order', 'statusLabels'));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:150',
            'customer_phone' => 'required|string|max:30',
            'customer_address' => 'nullable|string|max:255',
            'status' => 'required|in:pending,processing,completed,cancelled',
        ]);

        $order->update($validated);

        return redirect()->route('orders.show', $order)->with('success', 'Pedido actualizado correctamente.');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Pedido eliminado correctamente.');
    }
}
