<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $customers = $query->latest()->paginate(12)->withQueryString();

        $stats = [
            'total' => User::count(),
            'newThisMonth' => User::where('created_at', '>=', now()->startOfMonth())->count(),
        ];

        return view('admin.customers.index', compact('customers', 'stats'));
    }

    public function create()
    {
        return view('admin.customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:clientes,email',
            'password' => 'required|string|min:8|confirmed',
            'estado' => 'required|in:activo,inactivo',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'estado' => $validated['estado'],
        ]);

        return redirect()->route('customers.index')->with('success', 'Usuario creado correctamente.');
    }

    public function edit(User $customer)
    {
        return view('admin.customers.edit', compact('customer'));
    }

    public function update(Request $request, User $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('clientes', 'email')->ignore($customer->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'estado' => 'required|in:activo,inactivo',
        ]);

        $customer->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'estado' => $validated['estado'],
        ]);

        if (!empty($validated['password'])) {
            $customer->update(['password' => Hash::make($validated['password'])]);
        }

        return redirect()->route('customers.index')->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(Request $request, User $customer)
    {
        if ($customer->id === $request->user()->id) {
            return redirect()->route('customers.index')->with('error', 'No puedes eliminar tu propia cuenta.');
        }

        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'Usuario eliminado correctamente.');
    }
}
