<x-guest-layout>
<div class="bg-white rounded-2xl shadow-xl shadow-black/5 border border-[#e8e0d4] overflow-hidden">
    {{-- Accent header --}}
    <div class="h-1.5 bg-gradient-to-r from-[#B08D57] via-[#1B4332] to-[#B08D57]"></div>

    <div class="p-8 sm:p-10">
        {{-- Title --}}
        <div class="flex items-center gap-3 mb-1">
            <span class="w-11 h-11 rounded-xl bg-[#B08D57] flex items-center justify-center">
                <span class="material-symbols-outlined text-white text-2xl">person_add</span>
            </span>
            <h2 class="text-2xl font-bold tracking-tight text-[#1B4332]">Crear cuenta</h2>
        </div>
        <p class="text-sm text-gray-500 mb-7">Regístrate y disfruta de beneficios exclusivos.</p>

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-1.5">{{ __('Name') }}</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[#B08D57] text-[20px] pointer-events-none">badge</span>
                    <input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name"
                        placeholder="Tu nombre completo"
                        class="w-full pl-11 pr-4 py-3 rounded-xl border border-[#e8e0d4] bg-[#fdf9f2] text-sm text-gray-800 placeholder-gray-400 shadow-sm focus:border-[#B08D57] focus:ring-[#B08D57] focus:bg-white transition-colors">
                </div>
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <!-- Email Address -->
            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">{{ __('Email') }}</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[#B08D57] text-[20px] pointer-events-none">mail</span>
                    <input id="email" type="email" name="email" :value="old('email')" required autocomplete="username"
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
                    <input :type="show ? 'text' : 'password'" id="password" name="password" required autocomplete="new-password"
                        placeholder="Mínimo 8 caracteres"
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

            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-1.5">{{ __('Confirm Password') }}</label>
                <div class="relative" x-data="{ show: false }">
                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[#B08D57] text-[20px] pointer-events-none">verified_user</span>
                    <input :type="show ? 'text' : 'password'" id="password_confirmation" name="password_confirmation" required autocomplete="new-password"
                        placeholder="Repite tu contraseña"
                        class="w-full pl-11 pr-12 py-3 rounded-xl border border-[#e8e0d4] bg-[#fdf9f2] text-sm text-gray-800 placeholder-gray-400 shadow-sm focus:border-[#B08D57] focus:ring-[#B08D57] focus:bg-white transition-colors">
                    <button type="button" @click="show = !show"
                        class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-[#1B4332] transition-colors cursor-pointer"
                        :aria-label="show ? 'Ocultar contraseña' : 'Mostrar contraseña'">
                        <span class="material-symbols-outlined text-[22px]" :class="{ 'hidden': show }">visibility</span>
                        <span class="material-symbols-outlined text-[22px]" :class="{ 'hidden': !show }">visibility_off</span>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <!-- Submit -->
            <button type="submit"
                class="w-full inline-flex items-center justify-center gap-2 px-4 py-3.5 bg-[#1B4332] border border-transparent rounded-xl font-bold text-sm text-white uppercase tracking-widest hover:bg-[#245a44] focus:outline-none focus:ring-2 focus:ring-[#B08D57] focus:ring-offset-2 active:bg-[#123126] transition ease-in-out duration-150 shadow-lg shadow-[#1B4332]/25">
                <span class="material-symbols-outlined text-lg">person_add</span>
                {{ __('Registrarme') }}
            </button>

            <!-- Login link -->
            <div class="relative my-2">
                <div class="absolute inset-0 flex items-center">
                    <span class="w-full border-t border-[#e8e0d4]"></span>
                </div>
                <div class="relative flex justify-center">
                    <span class="bg-white px-4 text-xs uppercase tracking-widest text-gray-400">¿Ya tienes cuenta?</span>
                </div>
            </div>

            <a href="{{ route('login') }}"
                class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 border-2 border-[#B08D57] text-[#B08D57] rounded-xl font-bold text-sm hover:bg-[#B08D57] hover:text-white transition-colors">
                <span class="material-symbols-outlined text-lg">login</span>
                {{ __('Iniciar sesión') }}
            </a>
        </form>
    </div>
</div>
</x-guest-layout>
