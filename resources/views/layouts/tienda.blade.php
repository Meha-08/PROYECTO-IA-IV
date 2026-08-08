<!DOCTYPE html>
<html class="light" lang="es">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Contrive - Tienda')</title>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Hanken+Grotesk:wght@600;700;800&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">try{
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "secondary-container": "#d4a853",
                        "outline": "#a09890",
                        "surface-container-high": "#ece6dd",
                        "secondary": "#B08D57",
                        "slate-gray": "#6B6560",
                        "on-surface-variant": "#4A4540",
                        "surface-container": "#f5efe8",
                        "outline-variant": "#ddd5ca",
                        "surface-dim": "#e0d8ce",
                        "on-tertiary-container": "#b5b0a8",
                        "on-tertiary-fixed": "#1c1b1b",
                        "on-secondary": "#ffffff",
                        "on-secondary-fixed-variant": "#7a6030",
                        "background": "#FDF8F0",
                        "on-primary-fixed": "#0a1f15",
                        "primary-container": "#1B4332",
                        "on-secondary-container": "#8a6e3a",
                        "on-primary": "#ffffff",
                        "on-error-container": "#93000a",
                        "on-error": "#ffffff",
                        "on-secondary-fixed": "#5c4620",
                        "surface-container-lowest": "#ffffff",
                        "inverse-surface": "#2c2a26",
                        "surface-bright": "#FDF8F0",
                        "on-tertiary": "#ffffff",
                        "inverse-on-surface": "#f5efe8",
                        "primary-fixed": "#c7e9e4",
                        "secondary-fixed": "#f0e4cc",
                        "surface-container-highest": "#e8e0d4",
                        "tertiary-container": "#464340",
                        "inverse-primary": "#a8c8b8",
                        "on-tertiary-fixed-variant": "#474543",
                        "secondary-fixed-dim": "#d4b87a",
                        "surface-variant": "#e8e0d4",
                        "error": "#ba1a1a",
                        "on-primary-fixed-variant": "#1f5540",
                        "surface": "#FDF8F0",
                        "error-container": "#ffdad6",
                        "surface-container-low": "#f8f3ec",
                        "primary-fixed-dim": "#a8c8b8",
                        "steel-accent": "#D1CFC8",
                        "on-primary-container": "#a8d0c0",
                        "primary": "#1B4332",
                        "tertiary-fixed": "#e5e2e1",
                        "tertiary-fixed-dim": "#c8c6c5",
                        "on-background": "#1c1a16",
                        "tertiary": "#3d3a36",
                        "on-surface": "#1c1a16",
                        "blueprint-blue": "#F5F0E8",
                        "surface-tint": "#6b8a78"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "section-gap": "120px",
                        "margin-mobile": "16px",
                        "margin-desktop": "48px",
                        "container-max": "1280px",
                        "unit": "8px",
                        "gutter": "24px"
                    },
                    "fontFamily": {
                        "label-caps": ["jetbrainsMono"],
                        "button-text": ["hankenGrotesk"],
                        "body-lg": ["inter"],
                        "headline-md": ["hankenGrotesk"],
                        "display-xl": ["hankenGrotesk"],
                        "headline-lg-mobile": ["hankenGrotesk"],
                        "body-md": ["inter"],
                        "headline-lg": ["hankenGrotesk"]
                    },
                    "fontSize": {
                        "label-caps": ["12px", { "lineHeight": "16px", "letterSpacing": "0.1em", "fontWeight": "500" }],
                        "button-text": ["14px", { "lineHeight": "20px", "letterSpacing": "0.05em", "fontWeight": "600" }],
                        "body-lg": ["18px", { "lineHeight": "28px", "fontWeight": "400" }],
                        "headline-md": ["32px", { "lineHeight": "40px", "fontWeight": "600" }],
                        "display-xl": ["72px", { "lineHeight": "80px", "letterSpacing": "-0.02em", "fontWeight": "800" }],
                        "headline-lg-mobile": ["36px", { "lineHeight": "44px", "fontWeight": "700" }],
                        "body-md": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
                        "headline-lg": ["48px", { "lineHeight": "56px", "fontWeight": "700" }]
                    }
                },
            },
        }
    }catch(_e){}</script>
    <link rel="stylesheet" href="{{ asset('css/tienda.css') }}">
    @yield('head')
</head>
<body class="bg-background text-on-surface font-body-md antialiased">

    {{-- Top Bar --}}
    <div class="w-full bg-primary text-white py-2 px-margin-mobile md:px-margin-desktop text-xs flex justify-between items-center z-50 relative">
        <p>Descuento de invierno del <span class="text-secondary font-bold">50%</span> en todos tus pedidos!</p>
        <div class="flex items-center gap-2 cursor-pointer hover:text-secondary transition-colors">
            <span class="material-symbols-outlined text-xs">translate</span>
            <span>ES</span>
            <span class="material-symbols-outlined text-xs" data-original-icon="expand_more">expand_more</span>
        </div>
    </div>

    {{-- Header --}}
    <header class="w-full z-40 bg-surface/90 backdrop-blur-md border-b border-outline-variant transition-all duration-300 ease-in-out relative">
        <div class="flex justify-between items-center px-margin-mobile md:px-margin-desktop py-4 max-w-container-max mx-auto">
            <a class="flex items-center gap-2" href="{{ route('tienda') }}">
                <img alt="Posgrado Logo" class="h-8 md:h-10 object-contain" src="https://programas.posgradoupea.edu.bo/edugrids/assets/images/logo/logo.png">
            </a>
            <nav class="hidden md:flex items-center gap-8 font-button-text text-button-text uppercase text-xs">
                <div class="relative group">
                    <a class="text-secondary flex items-center gap-1 hover:opacity-80 transition-opacity" href="{{ route('tienda') }}">INICIO <span class="material-symbols-outlined text-xs">expand_more</span></a>
                    <div class="absolute left-0 top-full pt-4 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200">
                        <div class="bg-white shadow-xl border border-outline-variant/40 rounded-sm py-2 min-w-[220px] text-left">
                            <a href="#inicio" class="block px-5 py-2.5 text-xs font-semibold text-on-surface-variant hover:text-secondary hover:bg-surface-container/60 transition-colors">Página Principal</a>
                            <a href="#ofertas" class="block px-5 py-2.5 text-xs font-semibold text-on-surface-variant hover:text-secondary hover:bg-surface-container/60 transition-colors">Ofertas</a>
                            <a href="#porque-nosotros" class="block px-5 py-2.5 text-xs font-semibold text-on-surface-variant hover:text-secondary hover:bg-surface-container/60 transition-colors">Por Qué Elegirnos</a>
                        </div>
                    </div>
                </div>
                <a class="text-on-surface hover:text-secondary transition-colors" href="#nosotros">SOBRE NOSOTROS</a>
                <div class="relative group">
                    <a class="text-on-surface flex items-center gap-1 hover:text-secondary transition-colors" href="#productos">PÁGINAS <span class="material-symbols-outlined text-xs">expand_more</span></a>
                    <div class="absolute left-0 top-full pt-4 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200">
                        <div class="bg-white shadow-xl border border-outline-variant/40 rounded-sm py-2 min-w-[220px] text-left">
                            <a href="#productos" class="block px-5 py-2.5 text-xs font-semibold text-on-surface-variant hover:text-secondary hover:bg-surface-container/60 transition-colors">Nuestros Productos</a>
                            <a href="#nosotros" class="block px-5 py-2.5 text-xs font-semibold text-on-surface-variant hover:text-secondary hover:bg-surface-container/60 transition-colors">Sobre Nosotros</a>
                            <a href="#testimonios" class="block px-5 py-2.5 text-xs font-semibold text-on-surface-variant hover:text-secondary hover:bg-surface-container/60 transition-colors">Testimonios</a>
                            <a href="#newsletter" class="block px-5 py-2.5 text-xs font-semibold text-on-surface-variant hover:text-secondary hover:bg-surface-container/60 transition-colors">Boletín</a>
                        </div>
                    </div>
                </div>
                <div class="relative group">
                    <a class="text-on-surface flex items-center gap-1 hover:text-secondary transition-colors" href="#blog">BLOG <span class="material-symbols-outlined text-xs">expand_more</span></a>
                    <div class="absolute left-0 top-full pt-4 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200">
                        <div class="bg-white shadow-xl border border-outline-variant/40 rounded-sm py-2 min-w-[220px] text-left">
                            <a href="#blog" class="block px-5 py-2.5 text-xs font-semibold text-on-surface-variant hover:text-secondary hover:bg-surface-container/60 transition-colors">Últimas Publicaciones</a>
                            <a href="#testimonios" class="block px-5 py-2.5 text-xs font-semibold text-on-surface-variant hover:text-secondary hover:bg-surface-container/60 transition-colors">Opiniones de Clientes</a>
                            <a href="#newsletter" class="block px-5 py-2.5 text-xs font-semibold text-on-surface-variant hover:text-secondary hover:bg-surface-container/60 transition-colors">Suscríbete al Boletín</a>
                        </div>
                    </div>
                </div>
                <a class="text-on-surface hover:text-secondary transition-colors" href="#contacto">CONTACTO</a>
            </nav>
            <div class="flex items-center gap-6">
                <div class="hidden md:flex items-center gap-6 text-on-surface">
                    <button onclick="openSearch()" class="cursor-pointer hover:text-secondary transition-colors" title="Buscar productos">
                        <span class="material-symbols-outlined text-[20px]">search</span>
                    </button>
                    <a href="https://wa.me/59168529065?text={{ urlencode('Hola, quiero información sobre sus productos') }}" target="_blank" rel="noopener" title="Escríbenos por WhatsApp" class="hover:text-secondary transition-colors">
                        <svg viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5" aria-hidden="true">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                    </a>
                    <button onclick="openCart()" class="relative cursor-pointer hover:text-secondary transition-colors" title="Ver carrito">
                        <span class="material-symbols-outlined text-[20px]">shopping_bag</span>
                        <span id="cartCountBadge" class="absolute -top-2 -right-2 bg-secondary text-white text-[10px] min-w-4 h-4 px-1 flex items-center justify-center rounded-full font-bold">0</span>
                    </button>
                    @guest
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-4 py-2 border border-secondary text-secondary font-button-text text-xs uppercase hover:bg-secondary hover:text-white transition-colors rounded-sm">
                            <span class="material-symbols-outlined text-[16px]">login</span>
                            INICIAR SESIÓN
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-secondary text-white font-button-text text-xs uppercase hover:bg-secondary-container transition-colors rounded-sm">
                            <span class="material-symbols-outlined text-[16px]">person_add</span>
                            REGISTRAR
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-secondary text-white font-button-text text-xs uppercase hover:bg-secondary-container transition-colors rounded-sm">
                            <span class="material-symbols-outlined text-[16px]">dashboard</span>
                            DASHBOARD
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 border border-secondary text-secondary font-button-text text-xs uppercase hover:bg-secondary hover:text-white transition-colors rounded-sm cursor-pointer">
                                <span class="material-symbols-outlined text-[16px]">logout</span>
                                CERRAR SESIÓN
                            </button>
                        </form>
                    @endguest
                </div>
                <a href="https://wa.me/59168529065?text={{ urlencode('Hola, quiero información sobre sus productos') }}" target="_blank" rel="noopener" title="Escríbenos por WhatsApp" class="md:hidden flex items-center justify-center p-2 text-primary">
                    <svg viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6" aria-hidden="true">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                </a>
                <button onclick="openCart()" class="md:hidden relative flex items-center justify-center p-2 text-primary" title="Ver carrito">
                    <span class="material-symbols-outlined text-2xl">shopping_bag</span>
                    <span id="cartCountBadgeMobile" class="absolute top-0 right-0 bg-secondary text-white text-[9px] min-w-4 h-4 px-1 flex items-center justify-center rounded-full font-bold">0</span>
                </button>
                <button class="md:hidden flex items-center justify-center p-2 text-primary" onclick="toggleMobileMenu()">
                    <span class="material-symbols-outlined text-2xl">menu</span>
                </button>
            </div>
        </div>
    </header>

    {{-- Mobile Menu --}}
    <div id="mobileMenu" class="mobile-menu">
        <div class="mobile-menu-close" onclick="toggleMobileMenu()">
            <span class="material-symbols-outlined text-3xl">close</span>
        </div>
        <a href="{{ route('tienda') }}" onclick="toggleMobileMenu()">INICIO</a>
        <a href="#nosotros" onclick="toggleMobileMenu()">SOBRE NOSOTROS</a>
        <a href="#productos" onclick="toggleMobileMenu()">PÁGINAS</a>
        <a href="#blog" onclick="toggleMobileMenu()">BLOG</a>
        <a href="#contacto" onclick="toggleMobileMenu()">CONTACTO</a>
        <button onclick="toggleMobileMenu(); openSearch()" class="flex items-center gap-2 mt-2 px-6 py-3 border border-white/20 text-white rounded cursor-pointer hover:text-secondary hover:border-secondary transition-colors">
            <span class="material-symbols-outlined text-lg">search</span>
            BUSCAR PRODUCTOS
        </button>
        @guest
            <a href="{{ route('login') }}" onclick="toggleMobileMenu()" class="mt-4 px-6 py-3 border border-secondary text-secondary rounded">INICIAR SESIÓN</a>
            <a href="{{ route('register') }}" onclick="toggleMobileMenu()" class="px-6 py-3 bg-secondary text-white rounded">REGISTRAR</a>
        @else
            <a href="{{ route('dashboard') }}" onclick="toggleMobileMenu()" class="mt-4 px-6 py-3 bg-secondary text-white rounded">DASHBOARD</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" onclick="toggleMobileMenu()" class="w-full px-6 py-3 border border-secondary text-secondary rounded">CERRAR SESIÓN</button>
            </form>
        @endguest
    </div>

    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer id="contacto" class="w-full pt-20 pb-8 bg-[#1B4332] text-white/60 font-body-md text-[13px]">
        <div class="footer-grid max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
            <div class="col-span-1 pr-8">
                <img alt="Posgrado Logo" class="h-8 object-contain mb-6 invert brightness-0" src="https://programas.posgradoupea.edu.bo/edugrids/assets/images/logo/logo.png">
                <p class="mb-8 leading-relaxed">
                    Ofrecemos muebles de alta calidad con diseño exclusivo, atención personalizada y envío seguro a tu puerta. Tu satisfacción es nuestra prioridad.
                </p>
                <div class="flex gap-3">
                    <a class="w-8 h-8 rounded-full border border-white/20 flex items-center justify-center hover:bg-white hover:text-primary transition-colors" href="#"><span class="material-symbols-outlined text-sm">public</span></a>
                    <a class="w-8 h-8 rounded-full border border-white/20 flex items-center justify-center hover:bg-white hover:text-primary transition-colors" href="#"><span class="material-symbols-outlined text-sm">tag</span></a>
                    <a class="w-8 h-8 rounded-full border border-white/20 flex items-center justify-center hover:bg-white hover:text-primary transition-colors" href="#"><span class="material-symbols-outlined text-sm">work</span></a>
                    <a class="w-8 h-8 rounded-full border border-white/20 flex items-center justify-center hover:bg-white hover:text-primary transition-colors" href="#"><span class="material-symbols-outlined text-sm">play_circle</span></a>
                </div>
            </div>
            <div class="col-span-1 pl-0 md:pl-12">
                <h4 class="text-white font-headline-md text-[16px] mb-8 font-bold">Navegación</h4>
                <ul class="flex flex-col gap-4">
                    <li><a class="hover:text-white transition-colors flex items-center before:content-[''] before:w-1.5 before:h-1.5 before:bg-white/20 hover:before:bg-secondary before:rounded-full before:mr-3" href="{{ route('tienda') }}">Inicio</a></li>
                    <li><a class="hover:text-white transition-colors flex items-center before:content-[''] before:w-1.5 before:h-1.5 before:bg-white/20 hover:before:bg-secondary before:rounded-full before:mr-3" href="#">Tienda</a></li>
                    <li><a class="hover:text-white transition-colors flex items-center before:content-[''] before:w-1.5 before:h-1.5 before:bg-white/20 hover:before:bg-secondary before:rounded-full before:mr-3" href="#">Sobre Nosotros</a></li>
                    <li><a class="hover:text-white transition-colors flex items-center before:content-[''] before:w-1.5 before:h-1.5 before:bg-white/20 hover:before:bg-secondary before:rounded-full before:mr-3" href="#">Blog</a></li>
                    <li><a class="hover:text-white transition-colors flex items-center before:content-[''] before:w-1.5 before:h-1.5 before:bg-white/20 hover:before:bg-secondary before:rounded-full before:mr-3" href="#">Contacto</a></li>
                </ul>
            </div>
            <div class="col-span-1">
                <h4 class="text-white font-headline-md text-[16px] mb-8 font-bold">Soporte</h4>
                <ul class="flex flex-col gap-4">
                    <li><a class="hover:text-white transition-colors flex items-center before:content-[''] before:w-1.5 before:h-1.5 before:bg-white/20 hover:before:bg-secondary before:rounded-full before:mr-3" href="#">Términos de uso</a></li>
                    <li><a class="hover:text-white transition-colors flex items-center before:content-[''] before:w-1.5 before:h-1.5 before:bg-white/20 hover:before:bg-secondary before:rounded-full before:mr-3" href="#">Política de Privacidad</a></li>
                    <li><a class="hover:text-white transition-colors flex items-center before:content-[''] before:w-1.5 before:h-1.5 before:bg-white/20 hover:before:bg-secondary before:rounded-full before:mr-3" href="#">Política de Cookies</a></li>
                    <li><a class="hover:text-white transition-colors flex items-center before:content-[''] before:w-1.5 before:h-1.5 before:bg-white/20 hover:before:bg-secondary before:rounded-full before:mr-3" href="#">Últimas Publicaciones</a></li>
                    <li><a class="hover:text-white transition-colors flex items-center before:content-[''] before:w-1.5 before:h-1.5 before:bg-white/20 hover:before:bg-secondary before:rounded-full before:mr-3" href="#">Guía de Cuidado</a></li>
                </ul>
            </div>
            <div class="col-span-1">
                <h4 class="text-white font-headline-md text-[16px] mb-8 font-bold">Contáctanos</h4>
                <ul class="flex flex-col gap-5">
                    <li class="flex items-center gap-4"><span class="material-symbols-outlined text-white/40 text-[20px]">call</span><span>+ (238) 211 5236</span></li>
                    <li class="flex items-center gap-4"><span class="material-symbols-outlined text-white/40 text-[20px]">mail</span><span>hello@contrive.com</span></li>
                    <li class="flex items-start gap-4"><span class="material-symbols-outlined text-white/40 text-[20px] mt-1">location_on</span><span class="leading-relaxed">121 King Street Melbourne,<br>3000, Australia</span></li>
                </ul>
            </div>
        </div>
        <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop pt-8 border-t border-white/10 flex flex-col md:flex-row justify-between items-center gap-4 text-[11px] text-white/40">
            <p>© 2026 Mehaline Ayalala. Todos los derechos reservados.</p>
            <div class="flex gap-3 items-center">
                <svg class="h-5 w-auto" viewBox="0 0 50 32" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="50" height="32" rx="4" fill="white" fill-opacity="0.15"/><text x="25" y="20" text-anchor="middle" fill="white" fill-opacity="0.6" font-family="Inter,sans-serif" font-size="11" font-weight="700">VISA</text></svg>
                <svg class="h-5 w-auto" viewBox="0 0 50 32" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="50" height="32" rx="4" fill="white" fill-opacity="0.15"/><circle cx="20" cy="16" r="9" fill="#EB001B" fill-opacity="0.6"/><circle cx="30" cy="16" r="9" fill="#F79E1B" fill-opacity="0.6"/></svg>
                <svg class="h-5 w-auto" viewBox="0 0 50 32" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="50" height="32" rx="4" fill="white" fill-opacity="0.15"/><text x="25" y="20" text-anchor="middle" fill="white" fill-opacity="0.6" font-family="Inter,sans-serif" font-size="9" font-weight="700">PayPal</text></svg>
                <svg class="h-5 w-auto" viewBox="0 0 50 32" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="50" height="32" rx="4" fill="white" fill-opacity="0.15"/><text x="25" y="20" text-anchor="middle" fill="white" fill-opacity="0.6" font-family="Inter,sans-serif" font-size="9" font-weight="700">AMEX</text></svg>
            </div>
        </div>
    </footer>

    {{-- Carrito Drawer --}}
    <div id="cartOverlay" onclick="closeCart()" class="fixed inset-0 bg-black/50 z-[60] hidden"></div>
    <div id="cartDrawer" class="fixed top-0 right-0 h-full w-full max-w-md bg-background z-[70] shadow-2xl flex flex-col translate-x-full transition-transform duration-300 ease-in-out">
        <div class="flex items-center justify-between px-6 py-5 border-b border-outline-variant bg-surface">
            <div class="flex items-center gap-3">
                <span class="w-10 h-10 bg-primary rounded-full flex items-center justify-center">
                    <span class="material-symbols-outlined text-secondary text-[20px]">shopping_bag</span>
                </span>
                <div>
                    <h3 class="font-headline-md font-bold text-on-surface text-base">Tu Carrito</h3>
                    <p class="text-xs text-slate-gray" id="cartCountLabel">0 productos</p>
                </div>
            </div>
            <button onclick="closeCart()" class="p-2 hover:bg-surface-container rounded-full transition-colors cursor-pointer" title="Cerrar">
                <span class="material-symbols-outlined text-on-surface">close</span>
            </button>
        </div>

        <div id="cartItems" class="flex-1 overflow-y-auto px-6 py-4 space-y-4"></div>

        <div id="cartEmpty" class="flex-1 flex flex-col items-center justify-center px-8 text-center">
            <span class="material-symbols-outlined text-6xl text-outline-variant mb-4">shopping_bag</span>
            <p class="font-headline-md font-bold text-on-surface">Tu carrito está vacío</p>
            <p class="text-sm text-slate-gray mt-2">Explora el catálogo y agrega productos que te gusten.</p>
            <button onclick="closeCart()" class="mt-6 px-6 py-3 bg-secondary text-white font-button-text text-xs uppercase hover:bg-secondary-container transition-colors cursor-pointer">
                SEGUIR COMPRANDO
            </button>
        </div>

        <div id="cartFooter" class="hidden border-t border-outline-variant bg-surface px-6 py-5 space-y-4">
            <div class="flex items-center justify-between">
                <span class="text-sm text-slate-gray">Total</span>
                <span id="cartTotal" class="text-2xl font-headline-md font-bold text-primary">$0.00</span>
            </div>
            <button onclick="checkout()" class="w-full inline-flex items-center justify-center gap-2 px-6 py-4 bg-primary text-white font-button-text text-xs uppercase hover:bg-secondary transition-colors cursor-pointer">
                <span class="material-symbols-outlined text-[18px]">lock</span>
                Finalizar Compra
            </button>
        </div>
    </div>

    {{-- Búsqueda --}}
    <div id="searchOverlay" class="fixed inset-0 z-[75] hidden">
        <div class="absolute inset-0 bg-black/50" onclick="closeSearch()"></div>
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-2xl mt-20 px-4">
            <div class="bg-white rounded-xl shadow-2xl border border-outline-variant/40 overflow-hidden">
                <div class="flex items-center gap-3 px-5 py-4 border-b border-outline-variant/40">
                    <span class="material-symbols-outlined text-primary">search</span>
                    <input id="searchInput" type="text" placeholder="Buscar muebles, categorías..." class="w-full bg-transparent focus:outline-none text-on-surface placeholder-slate-gray" autocomplete="off">
                    <button onclick="closeSearch()" class="text-slate-gray hover:text-on-surface transition-colors cursor-pointer" title="Cerrar búsqueda">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>
                <div id="searchResults" class="max-h-[60vh] overflow-y-auto p-2"></div>
                <div id="searchEmpty" class="hidden p-8 text-center text-slate-gray text-sm">No se encontraron productos.</div>
            </div>
        </div>
    </div>

    {{-- Toast Carrito --}}
    <div id="cartToast" class="fixed bottom-6 left-1/2 -translate-x-1/2 z-[80] hidden">
        <div class="flex items-center gap-3 px-5 py-3.5 bg-primary text-white rounded-full shadow-2xl">
            <span class="material-symbols-outlined text-secondary text-xl">check_circle</span>
            <span id="cartToastMsg" class="text-sm font-semibold">Producto agregado al carrito</span>
        </div>
    </div>

    {{-- Detalles de Producto --}}
    <div id="productDetailsOverlay" class="fixed inset-0 bg-black/50 z-[85] hidden items-center justify-center p-4" onclick="if(event.target===this)closeProductDetails()">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl overflow-hidden max-h-[90vh] overflow-y-auto" onclick="event.stopPropagation()">
            <div class="grid grid-cols-1 md:grid-cols-2">
                <div class="bg-[#FAF6F0] flex flex-col items-center justify-center gap-6 p-8 min-h-[280px]">
                    <img id="pdImage" class="w-full h-full object-contain mix-blend-multiply max-h-[300px]" src="" alt="">
                    <div id="pdQrWrap" class="hidden flex-col items-center gap-2 bg-white p-3 rounded-lg border border-outline-variant/40">
                        <img id="pdQrImage" class="w-28 h-28 object-contain" src="" alt="Código QR del producto">
                        <span class="text-[10px] uppercase tracking-wider text-slate-gray font-semibold">Código QR</span>
                    </div>
                </div>
                <div class="p-6 md:p-8 flex flex-col">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <span id="pdCategory" class="inline-block bg-secondary/10 text-secondary px-3 py-1 rounded-full text-[10px] font-semibold uppercase tracking-wider mb-3"></span>
                            <h3 id="pdTitle" class="font-headline-md font-bold text-on-surface text-2xl leading-snug m-0"></h3>
                        </div>
                        <button onclick="closeProductDetails()" class="p-2 hover:bg-surface-container rounded-full transition-colors cursor-pointer" title="Cerrar">
                            <span class="material-symbols-outlined text-on-surface">close</span>
                        </button>
                    </div>
                    <div class="flex items-baseline gap-3 mt-5 pb-5 border-b border-outline-variant/40">
                        <span id="pdPrice" class="text-3xl font-bold text-secondary"></span>
                        <span id="pdOldPrice" class="text-outline line-through text-sm"></span>
                    </div>
                    <div class="mt-5">
                        <p class="font-label-caps text-[10px] uppercase tracking-[0.2em] text-slate-gray mb-2">Descripción</p>
                        <p id="pdDescription" class="text-sm text-slate-gray leading-relaxed"></p>
                    </div>
                    <div class="mt-auto pt-6">
                        <button onclick="addToCart(pdCurrentId)" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-primary text-white font-button-text text-xs uppercase hover:bg-secondary transition-colors cursor-pointer rounded-sm">
                            <span class="material-symbols-outlined text-[18px]">add_shopping_cart</span>
                            Agregar al Carrito
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/tienda.js') }}"></script>
    @yield('scripts')
</body>
</html>
