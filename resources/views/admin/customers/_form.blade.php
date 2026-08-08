@include('admin.partials.errors')

<form method="POST" action="{{ $action }}">
    @csrf
    @if (isset($method))
    @method($method)
    @endif

    <div class="max-w-2xl">
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="font-heading font-bold text-gray-900 text-sm uppercase tracking-wider mb-4">Datos del Usuario</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nombre completo *</label>
                    <input type="text" name="name" value="{{ old('name', $customer->name ?? '') }}" required placeholder="Nombre del usuario" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Correo electrónico *</label>
                    <input type="email" name="email" value="{{ old('email', $customer->email ?? '') }}" required placeholder="cliente@correo.com" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Estado *</label>
                        <select name="estado" required class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
                            <option value="activo" @selected(old('estado', $customer->estado ?? 'activo') === 'activo')>Activo</option>
                            <option value="inactivo" @selected(old('estado', $customer->estado ?? 'activo') === 'inactivo')>Inactivo</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">{{ isset($customer) ? 'Nueva contraseña' : 'Contraseña *' }}</label>
                        <input type="password" name="password" {{ isset($customer) ? '' : 'required' }} placeholder="{{ isset($customer) ? 'Dejar en blanco para no cambiar' : 'Mínimo 8 caracteres' }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Confirmar contraseña</label>
                        <input type="password" name="password_confirmation" placeholder="Repite la contraseña" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-3">
            <a href="{{ route('customers.index') }}" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm font-semibold text-gray-600 hover:bg-gray-100 transition-colors">Cancelar</a>
            <button type="submit" class="flex items-center gap-2 px-6 py-2.5 bg-[#1B4332] text-white rounded-lg text-sm font-semibold hover:bg-[#245a44] transition-colors">
                <span class="material-symbols-outlined text-[18px]">save</span>
                {{ $buttonText }}
            </button>
        </div>
    </div>
</form>
