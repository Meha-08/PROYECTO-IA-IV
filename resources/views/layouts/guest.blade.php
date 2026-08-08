<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased bg-[#FDF8F0]">

        <div class="min-h-screen flex">

            {{-- Left brand panel --}}
            <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden bg-[#1B4332] flex-col justify-between p-12 lg:p-16 text-white">

                {{-- Decorative shapes --}}
                <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-[#B08D57]/20 blur-3xl"></div>
                <div class="absolute top-1/3 -left-32 w-80 h-80 rounded-full bg-white/5 blur-3xl"></div>
                <div class="absolute -bottom-32 -right-16 w-96 h-96 rounded-full bg-[#B08D57]/15 blur-3xl"></div>
                <span class="material-symbols-outlined absolute top-20 left-12 text-[#B08D57]/60 text-5xl rotate-6">weekend</span>
                <span class="material-symbols-outlined absolute bottom-40 right-14 text-white/10 text-7xl -rotate-12">chair</span>
                <span class="material-symbols-outlined absolute top-1/2 left-1/4 text-white/10 text-6xl rotate-12">light</span>

                {{-- Brand --}}
                <div class="relative flex items-center gap-3">
                    <span class="w-12 h-12 rounded-full bg-[#B08D57] flex items-center justify-center shadow-lg shadow-black/20">
                        <span class="material-symbols-outlined text-[#1B4332] text-2xl">weekend</span>
                    </span>
                    <div>
                        <p class="font-headline-md font-bold text-lg leading-tight tracking-tight">Contrive</p>
                        <p class="text-white/50 text-xs uppercase tracking-[0.2em]">Muebles & Diseño</p>
                    </div>
                </div>

                {{-- Headline --}}
                <div class="relative">
                    <h1 class="text-4xl xl:text-5xl font-bold leading-tight tracking-tight">
                        Da vida a tu<br />
                        espacio con <span class="text-[#d4a853]">estilo.</span>
                    </h1>
                    <p class="mt-5 text-white/60 text-base leading-relaxed max-w-md">
                        Accede a tu cuenta para gestionar tus pedidos, favoritos y una experiencia de compra hecha a tu medida.
                    </p>
                </div>

                {{-- Features --}}
                <div class="relative space-y-4">
                    <div class="flex items-center gap-3 text-sm text-white/80">
                        <span class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center">
                            <span class="material-symbols-outlined text-[#d4a853] text-lg">verified</span>
                        </span>
                        Productos de alta calidad y diseño exclusivo
                    </div>
                    <div class="flex items-center gap-3 text-sm text-white/80">
                        <span class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center">
                            <span class="material-symbols-outlined text-[#d4a853] text-lg">local_shipping</span>
                        </span>
                        Envío seguro y atención personalizada
                    </div>
                    <div class="flex items-center gap-3 text-sm text-white/80">
                        <span class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center">
                            <span class="material-symbols-outlined text-[#d4a853] text-lg">support_agent</span>
                        </span>
                        Soporte dedicado cuando lo necesites
                    </div>
                </div>
            </div>

            {{-- Right form panel --}}
            <div class="flex-1 flex flex-col items-center justify-center px-6 py-10 sm:py-16">

                {{-- Mobile brand --}}
                <div class="lg:hidden mb-8 flex flex-col items-center">
                    <span class="w-16 h-16 rounded-full bg-[#1B4332] flex items-center justify-center shadow-lg">
                        <span class="material-symbols-outlined text-[#d4a853] text-3xl">weekend</span>
                    </span>
                    <p class="mt-3 font-bold text-xl tracking-tight text-[#1B4332]">Contrive</p>
                </div>

                <div class="w-full max-w-md">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
