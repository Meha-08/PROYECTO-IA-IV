<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\SellerNotification;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $activeProducts = Product::active()->count();
        $inactiveProducts = $totalProducts - $activeProducts;
        $avgPrice = Product::avg('price') ?? 0;

        $productsWithDiscount = Product::whereNotNull('discount_price')
            ->where('discount_start', '<=', now())
            ->where('discount_end', '>=', now())
            ->count();

        $totalCartItems = Cart::count();
        $totalCartRevenue = Cart::sum('total_price');

        $topProducts = Product::active()
            ->orderByDesc('created_at')
            ->limit(5)
            ->get(['id', 'title', 'price', 'discount_price', 'is_active']);

        $recentNotifications = SellerNotification::with('product')
            ->latest()
            ->limit(5)
            ->get();

        $notificationStats = [
            'pending' => SellerNotification::where('status', 'pending')->count(),
            'sent' => SellerNotification::where('status', 'sent')->count(),
            'read' => SellerNotification::where('status', 'read')->count(),
        ];

        $today = Carbon::now();
        $greeting = match(true) {
            $today->hour < 12 => 'Buenos días',
            $today->hour < 18 => 'Buenas tardes',
            default => 'Buenas noches',
        };
        $dateFormatted = $today->translatedFormat('d \d\e F, Y');

        return view('admin.dashboard', compact(
            'totalProducts',
            'activeProducts',
            'inactiveProducts',
            'avgPrice',
            'productsWithDiscount',
            'totalCartItems',
            'totalCartRevenue',
            'topProducts',
            'recentNotifications',
            'notificationStats',
            'greeting',
            'dateFormatted',
        ));
    }
}
