<x-guest-layout>
<div class="bg-white rounded-2xl shadow-xl shadow-black/5 border border-[#e8e0d4] overflow-hidden">
    {{-- Accent header --}}
    <div class="h-1.5 bg-gradient-to-r from-[#1B4332] via-[#B08D57] to-[#1B4332]"></div>

    <div class="p-8 sm:p-10">
        {{-- Title --}}
        <div class="flex items-center gap-3 mb-1">
            <span class="w-11 h-11 rounded-xl bg-[#1B4332] flex items-center justify-center">
                <span class="material-symbols-outlined text-[#d4a853] text-2xl">login</span>
            </span>
            <h2 class="text-2xl font-bold tracking-tight text-[#1B4332]">Bienvenido de nuevo</h2>
        </div>
        <p class="text-sm text-gray-500 mb-7">Inicia sesión para continuar tu experiencia de compra.</p>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <!-- Email Address -->
            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">{{ __('Email') }}</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[#B08D57] text-[20px] pointer-events-none">mail</span>
                    <input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username"
                        placeholder="tucorreo@ejemplo.com"
                        class="w-full pl-11 pr-4 py-3 rounded-xl border border-[#e8e0d4] bg-[#fdf9f2] text-sm text-gray-800 placeholder-gray-400 shadow-sm focus:border-[#B08D57] focus:ring-[#B08D57] focus:bg-white transition-colors">
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-1.5">{{ __('Password') }}</label>
                <div class="relative" x-data="{ show: false }">
                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[#B08D57] text-[20px] pointer-events-none">lock</span>
                    <input :type="show ? 'text' : 'password'" id="password" name="password" required autocomplete="current-password"
                        placeholder="••••••••"
                        class="w-full pl-11 pr-12 py-3 rounded-xl border border-[#e8e0d4] bg-[#fdf9f2] text-sm text-gray-800 placeholder-gray-400 shadow-sm focus:border-[#B08D57] focus:ring-[#B08D57] focus:bg-white transition-colors">
                    <button type="button" @click="show = !show"
                        class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-[#1B4332] transition-colors cursor-pointer"
                        :aria-label="show ? 'Ocultar contraseña' : 'Mostrar contraseña'">
                        <span class="material-symbols-outlined text-[22px]" :class="{ 'hidden': show }">visibility</span>
                        <span class="material-symbols-outlined text-[22px]" :class="{ 'hidden': !show }">visibility_off</span>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me & Forgot -->
            <div class="flex items-center justify-between">
                <label for="remember_me" class="inline-flex items-center cursor-pointer select-none">
                    <input id="remember_me" type="checkbox" name="remember"
                        class="rounded border-gray-300 text-[#1B4332] shadow-sm focus:ring-[#B08D57] focus:ring-offset-0 cursor-pointer">
                    <span class="ms-2 text-sm text-gray-600">{{ __('Recuérdame') }}</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-sm font-medium text-[#B08D57] hover:text-[#8a6e3a] transition-colors" href="{{ route('password.request') }}">
                        {{ __('¿Olvidaste tu contraseña?') }}
                    </a>
                @endif
            </div>

            <!-- Submit -->
            <button type="submit"
                class="w-full inline-flex items-center justify-center gap-2 px-4 py-3.5 bg-[#1B4332] border border-transparent rounded-xl font-bold text-sm text-white uppercase tracking-widest hover:bg-[#245a44] focus:outline-none focus:ring-2 focus:ring-[#B08D57] focus:ring-offset-2 active:bg-[#123126] transition ease-in-out duration-150 shadow-lg shadow-[#1B4332]/25">
                <span class="material-symbols-outlined text-lg">arrow_forward</span>
                {{ __('Iniciar sesión') }}
            </button>

            <!-- Register link -->
            @if (Route::has('register'))
                <div class="relative my-2">
                    <div class="absolute inset-0 flex items-center">
                        <span class="w-full border-t border-[#e8e0d4]"></span>
                    </div>
                    <div class="relative flex justify-center">
                        <span class="bg-white px-4 text-xs uppercase tracking-widest text-gray-400">¿Nuevo aquí?</span>
                    </div>
                </div>

                <a href="{{ route('register') }}"
                    class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 border-2 border-[#B08D57] text-[#B08D57] rounded-xl font-bold text-sm hover:bg-[#B08D57] hover:text-white transition-colors">
                    <span class="material-symbols-outlined text-lg">person_add</span>
                    {{ __('Crear una cuenta') }}
                </a>
            @endif
        </form>
    </div>
</div>
</x-guest-layout>
