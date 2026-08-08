<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $months = max(1, min((int) $request->get('months', 6), 12));

        $revenue = Order::where('status', '!=', 'cancelled')->sum('total_price');
        $ordersCount = Order::where('status', '!=', 'cancelled')->count();
        $avgOrder = $ordersCount > 0 ? $revenue / $ordersCount : 0;

        $topProducts = OrderItem::selectRaw('product_id, product_title, SUM(quantity) as total_qty, SUM(total_price) as total_sales')
            ->groupBy('product_id', 'product_title')
            ->orderByDesc('total_sales')
            ->limit(8)
            ->get();

        $ordersByStatus = Order::selectRaw('status, COUNT(*) as count, SUM(total_price) as amount')
            ->groupBy('status')
            ->get();

        $monthly = Order::where('status', '!=', 'cancelled')
            ->where('created_at', '>=', now()->subMonths($months - 1)->startOfMonth())
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, SUM(total_price) as total")
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->keyBy('month');

        $labels = [];
        $values = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $key = now()->subMonths($i)->format('Y-m');
            $labels[] = now()->subMonths($i)->translatedFormat('M Y');
            $values[] = (float) ($monthly[$key]->total ?? 0);
        }
        $maxValue = max($values) ?: 1;

        $stats = [
            'revenue' => $revenue,
            'orders' => $ordersCount,
            'avgOrder' => $avgOrder,
            'products' => Product::count(),
            'customers' => User::count(),
            'avgRating' => round(Review::avg('rating') ?? 0, 1),
            'reviews' => Review::count(),
            'couponUses' => Coupon::sum('uses_count'),
            'publishedPosts' => BlogPost::where('status', 'published')->count(),
        ];

        return view('admin.reports.index', compact(
            'stats',
            'topProducts',
            'ordersByStatus',
            'labels',
            'values',
            'maxValue',
            'months',
        ));
    }
}
