<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    protected array $fields = [
        'site_name' => ['label' => 'Nombre de la Tienda', 'type' => 'text'],
        'site_currency' => ['label' => 'Símbolo de Moneda', 'type' => 'text'],
        'contact_email' => ['label' => 'Correo de Contacto', 'type' => 'email'],
        'contact_phone' => ['label' => 'Teléfono de Contacto', 'type' => 'text'],
        'contact_address' => ['label' => 'Dirección', 'type' => 'text'],
        'free_shipping_threshold' => ['label' => 'Envío Gratis desde ($)', 'type' => 'number'],
    ];

    public function index()
    {
        $fields = $this->fields;
        $values = [];

        foreach (array_keys($fields) as $key) {
            $values[$key] = Setting::get($key, '');
        }

        return view('admin.settings.index', compact('fields', 'values'));
    }

    public function update(Request $request)
    {
        foreach (array_keys($this->fields) as $key) {
            Setting::set($key, $request->input($key, ''));
        }

        return redirect()->route('settings.index')->with('success', 'Configuración guardada correctamente.');
    }
}
