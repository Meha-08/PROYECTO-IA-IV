<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductContact;
use App\Models\SellerNotification;
use Illuminate\Http\Request;

class SellerNotificationController extends Controller
{
    public function index()
    {
        $notifications = SellerNotification::with(['product', 'productContact'])
            ->latest()
            ->get();

        return response()->json($notifications);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:productos,id',
            'product_contact_id' => 'required|exists:contactos,id',
            'message' => 'nullable|string|max:1000',
        ]);

        $notification = SellerNotification::create([
            'user_id' => auth()->id(),
            'product_id' => $validated['product_id'],
            'product_contact_id' => $validated['product_contact_id'],
            'message' => $validated['message'],
            'status' => 'pending',
        ]);

        return response()->json(['success' => true, 'notification' => $notification->load(['product', 'productContact'])]);
    }

    public function update(Request $request, SellerNotification $sellerNotification)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,sent,read',
        ]);

        $sellerNotification->update(['status' => $validated['status']]);

        return response()->json(['success' => true, 'notification' => $sellerNotification->fresh(['product', 'productContact'])]);
    }

    public function destroy(SellerNotification $sellerNotification)
    {
        $sellerNotification->delete();
        return response()->json(['success' => true]);
    }

    public function stats()
    {
        return response()->json([
            'pending' => SellerNotification::where('status', 'pending')->count(),
            'sent' => SellerNotification::where('status', 'sent')->count(),
            'read' => SellerNotification::where('status', 'read')->count(),
            'total' => SellerNotification::count(),
        ]);
    }
}
