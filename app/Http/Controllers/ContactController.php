<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductContact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $query = ProductContact::with('product');

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('phone', 'like', "%{$search}%")
                    ->orWhere('whatsapp', 'like', "%{$search}%")
                    ->orWhere('contact_name', 'like', "%{$search}%")
                    ->orWhereHas('product', fn ($p) => $p->where('title', 'like', "%{$search}%"));
            });
        }

        $contacts = $query->latest()->paginate(12)->withQueryString();

        $stats = [
            'total' => ProductContact::count(),
            'withWhatsapp' => ProductContact::whereNotNull('whatsapp')->count(),
            'products' => ProductContact::distinct('product_id')->count('product_id'),
        ];

        return view('admin.contacts.index', compact('contacts', 'stats'));
    }

    public function create()
    {
        $products = Product::orderBy('title')->get(['id', 'title']);
        return view('admin.contacts.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:productos,id',
            'phone' => 'required|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'contact_name' => 'nullable|string|max:100',
        ]);

        ProductContact::create($validated);

        return redirect()->route('contacts.index')->with('success', 'Contacto creado correctamente.');
    }

    public function edit(ProductContact $contact)
    {
        $products = Product::orderBy('title')->get(['id', 'title']);
        return view('admin.contacts.edit', compact('contact', 'products'));
    }

    public function update(Request $request, ProductContact $contact)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:productos,id',
            'phone' => 'required|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'contact_name' => 'nullable|string|max:100',
        ]);

        $contact->update($validated);

        return redirect()->route('contacts.index')->with('success', 'Contacto actualizado correctamente.');
    }

    public function destroy(ProductContact $contact)
    {
        $contact->delete();

        return redirect()->route('contacts.index')->with('success', 'Contacto eliminado correctamente.');
    }
}
