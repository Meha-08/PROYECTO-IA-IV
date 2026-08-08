<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Contrive - Admin')</title>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Hanken+Grotesk:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    sidebar: '#2D6A4F',
                    sidebarHover: '#3A7D60',
                    card: '#ffffff',
                    bodyBg: '#FDF8F0',
                    accent: '#B08D57',
                    accentLight: '#d4a853',
                    success: '#16a34a',
                    warning: '#f59e0b',
                    info: '#3b82f6',
                    danger: '#ef4444',
                },
                fontFamily: {
                    sans: ['Inter', 'sans-serif'],
                    heading: ['Hanken Grotesk', 'sans-serif'],
                }
            }
        }
    }
    </script>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    @yield('head')
</head>
<body class="bg-bodyBg text-gray-800">
<div class="flex min-h-screen">

    {{-- Sidebar --}}
    @php $active = $sidebar_active ?? 'resumen'; @endphp
    <aside id="sidebar" class="w-64 bg-sidebar text-white/80 flex-shrink-0 flex flex-col transition-all duration-300 fixed h-screen z-30 lg:sticky lg:top-0 overflow-y-auto -translate-x-full lg:translate-x-0">
        <div class="p-5 border-b border-white/15">
            <a href="{{ route('tienda') }}" class="flex items-center gap-3 no-underline">
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <span class="material-symbols-outlined text-white text-xl">storefront</span>
                </div>
                <div>
                    <h1 class="text-white font-heading font-bold text-lg leading-none m-0">Contrive</h1>
                    <p class="text-[10px] text-white/50 mt-1 m-0">Panel de Administración</p>
                </div>
            </a>
        </div>
        <nav class="py-4">
            <p class="px-5 text-[10px] uppercase tracking-widest text-white/40 mb-2 font-semibold">Menú Principal</p>
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ $active === 'resumen' ? 'active' : '' }} flex items-center gap-3 px-5 py-2.5 text-sm no-underline {{ $active === 'resumen' ? 'text-white' : 'text-white/80' }}">
                <span class="material-symbols-outlined text-[18px]">dashboard</span>Resumen
            </a>
            <a href="{{ route('orders.index') }}" class="sidebar-link {{ $active === 'pedidos' ? 'active' : '' }} flex items-center gap-3 px-5 py-2.5 text-sm no-underline {{ $active === 'pedidos' ? 'text-white' : 'text-white/80' }}">
                <span class="material-symbols-outlined text-[18px]">shopping_cart</span>Pedidos
            </a>
            <a href="{{ route('productos') }}" class="sidebar-link {{ $active === 'productos' ? 'active' : '' }} flex items-center gap-3 px-5 py-2.5 text-sm no-underline {{ $active === 'productos' ? 'text-white' : 'text-white/80' }}">
                <span class="material-symbols-outlined text-[18px]">inventory_2</span>Productos
            </a>
            <a href="{{ route('listado') }}" class="sidebar-link {{ $active === 'listado' ? 'active' : '' }} flex items-center gap-3 px-5 py-2.5 text-sm no-underline {{ $active === 'listado' ? 'text-white' : 'text-white/80' }}">
                <span class="material-symbols-outlined text-[18px]">table_rows</span>Lista Productos
            </a>
            <a href="{{ route('categories.index') }}" class="sidebar-link {{ $active === 'categorias' ? 'active' : '' }} flex items-center gap-3 px-5 py-2.5 text-sm no-underline {{ $active === 'categorias' ? 'text-white' : 'text-white/80' }}">
                <span class="material-symbols-outlined text-[18px]">category</span>Categorías
            </a>
            <a href="{{ route('contacts.index') }}" class="sidebar-link {{ $active === 'contactos' ? 'active' : '' }} flex items-center gap-3 px-5 py-2.5 text-sm no-underline {{ $active === 'contactos' ? 'text-white' : 'text-white/80' }}">
                <span class="material-symbols-outlined text-[18px]">mail</span>Contactos
            </a>
            <a href="{{ route('customers.index') }}" class="sidebar-link {{ $active === 'clientes' ? 'active' : '' }} flex items-center gap-3 px-5 py-2.5 text-sm no-underline {{ $active === 'clientes' ? 'text-white' : 'text-white/80' }}">
                <span class="material-symbols-outlined text-[18px]">people</span>Usuarios
            </a>
            <p class="px-5 text-[10px] uppercase tracking-widest text-white/40 mb-2 mt-4 font-semibold">Gestión</p>
            <a href="{{ route('coupons.index') }}" class="sidebar-link {{ $active === 'cupones' ? 'active' : '' }} flex items-center gap-3 px-5 py-2.5 text-sm no-underline {{ $active === 'cupones' ? 'text-white' : 'text-white/80' }}">
                <span class="material-symbols-outlined text-[18px]">local_offer</span>Cupones
            </a>
            <a href="{{ route('reviews.index') }}" class="sidebar-link {{ $active === 'resenas' ? 'active' : '' }} flex items-center gap-3 px-5 py-2.5 text-sm no-underline {{ $active === 'resenas' ? 'text-white' : 'text-white/80' }}">
                <span class="material-symbols-outlined text-[18px]">star</span>Reseñas
            </a>
            <a href="{{ route('blog.index') }}" class="sidebar-link {{ $active === 'blog' ? 'active' : '' }} flex items-center gap-3 px-5 py-2.5 text-sm no-underline {{ $active === 'blog' ? 'text-white' : 'text-white/80' }}">
                <span class="material-symbols-outlined text-[18px]">campaign</span>Blog
            </a>
            <p class="px-5 text-[10px] uppercase tracking-widest text-white/40 mb-2 mt-4 font-semibold">Sistema</p>
            <a href="{{ route('settings.index') }}" class="sidebar-link {{ $active === 'configuracion' ? 'active' : '' }} flex items-center gap-3 px-5 py-2.5 text-sm no-underline {{ $active === 'configuracion' ? 'text-white' : 'text-white/80' }}">
                <span class="material-symbols-outlined text-[18px]">settings</span>Configuración
            </a>
            <a href="{{ route('reports.index') }}" class="sidebar-link {{ $active === 'reportes' ? 'active' : '' }} flex items-center gap-3 px-5 py-2.5 text-sm no-underline {{ $active === 'reportes' ? 'text-white' : 'text-white/80' }}">
                <span class="material-symbols-outlined text-[18px]">analytics</span>Reportes
            </a>
        </nav>
        <div class="p-4 border-t border-white/15 mt-auto space-y-2">
            <a href="{{ route('tienda') }}" class="flex items-center justify-center gap-2 px-4 py-2.5 bg-white/15 hover:bg-white/25 rounded-lg transition-colors text-sm no-underline text-white font-semibold">
                <span class="material-symbols-outlined text-[18px]">logout</span>Volver a la Tienda
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 bg-white/15 hover:bg-red-500/30 rounded-lg transition-colors text-sm text-white font-semibold">
                    <span class="material-symbols-outlined text-[18px]">exit_to_app</span>Cerrar Sesión
                </button>
            </form>
        </div>
    </aside>

    {{-- Mobile overlay --}}
    <div id="overlay" class="fixed inset-0 bg-black/50 z-20 hidden lg:hidden" onclick="toggleSidebar()"></div>

    {{-- Main Content --}}
    <div class="flex-1 flex flex-col min-w-0">

        {{-- Top Bar --}}
        <header class="bg-white border-b border-gray-200 px-4 lg:px-6 py-3 flex items-center justify-between sticky top-0 z-10">
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()" class="lg:hidden p-1.5 hover:bg-gray-100 rounded-lg">
                    <span class="material-symbols-outlined text-lg">menu</span>
                </button>
                @yield('header-left')
            </div>
            <div class="flex items-center gap-3">
                @yield('header-right')
                <button class="relative p-1.5 hover:bg-gray-100 rounded-lg transition-colors">
                    <span class="material-symbols-outlined text-lg text-gray-600">notifications</span>
                    <span class="absolute top-0.5 right-0.5 w-2 h-2 bg-danger rounded-full border-2 border-white"></span>
                </button>
                <div class="flex items-center gap-2 pl-3 border-l border-gray-200">
                    @php $name = auth()->user()->name ?? 'Admin'; $initials = collect(explode(' ', $name))->take(2)->map(fn ($w) => strtoupper(mb_substr($w, 0, 1)))->join(''); @endphp
                    <div class="w-8 h-8 rounded-full bg-accent flex items-center justify-center text-white font-bold text-xs">{{ $initials }}</div>
                    <div class="hidden md:block">
                        <p class="text-sm font-semibold leading-none m-0">{{ $name }}</p>
                        <p class="text-[10px] text-gray-400 mt-0.5 m-0">{{ auth()->user()->email ?? 'Administrador' }}</p>
                    </div>
                </div>
            </div>
        </header>

        {{-- Content --}}
        <main class="p-4 lg:p-6">
            @yield('content')
        </main>

        {{-- Footer --}}
        <footer class="px-4 lg:px-6 py-3 border-t border-gray-200 bg-white mt-auto">
            <div class="flex flex-col sm:flex-row items-center justify-between text-xs text-gray-400">
                <p>© 2026 Mehaline Ayalala. Todos los derechos reservados.</p>
                <p>Contrive Admin Panel v1.0</p>
            </div>
        </footer>
    </div>
</div>

@yield('content-bottom')

<script src="{{ asset('js/admin.js') }}"></script>
@yield('scripts')
</body>
</html>
