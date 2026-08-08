@extends('layouts.tienda')

@section('title', 'Contrive - Tu Tienda de Muebles')

@section('content')
{{-- Hero Section --}}
<section id="inicio" class="relative w-full min-h-[90vh] flex items-center overflow-hidden bg-[#FAF6F0]">
    <div class="absolute right-0 top-0 w-1/2 h-full bg-[#E8DFD0] rounded-bl-[100px] z-0 hidden md:block"></div>
    <div class="absolute left-[-100px] bottom-[-100px] w-[300px] h-[300px] bg-primary rounded-tr-[100px] z-0 hidden md:block"></div>
    <div class="relative z-10 w-full max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop flex flex-col md:flex-row items-center justify-between gap-12 pt-12 pb-24">
        <div class="md:w-[45%] flex flex-col items-start z-20 mt-12 md:mt-0">
            <div class="flex items-center gap-4 mb-6">
                <div class="h-[2px] w-8 bg-secondary"></div>
                <p class="font-label-caps text-[11px] text-slate-gray uppercase tracking-[0.2em]">MEJORES MUEBLES</p>
            </div>
            <h1 class="hero-title font-display-xl text-headline-lg-mobile md:text-[64px] leading-[1.1] text-[#1c1a16] mb-6">
                ¡Descubre Muebles con Estilo para Cada Habitación!
            </h1>
            <p class="font-body-md text-on-surface-variant mb-10 max-w-md leading-relaxed">
                Explora nuestra colección seleccionada de muebles modernos y atemporales diseñados para elevar tu hogar.
            </p>
            <a class="inline-flex items-center justify-center px-8 py-4 bg-secondary text-white font-button-text text-sm uppercase hover:bg-secondary-container transition-colors shadow-sm" href="#productos">
                COMPRAR AHORA
            </a>
        </div>
        <div class="md:w-[55%] relative w-full flex items-center justify-center min-h-[500px]">
            <div class="absolute z-0 w-[80%] h-[80%] rounded-full bg-white opacity-40 blur-2xl"></div>
            <img alt="Hero Furniture" class="relative z-10 w-full max-w-[700px] h-auto object-cover drop-shadow-2xl" src="https://html.designingmedia.com/contrive/assets/images/discount-image3.jpg">
            <div class="absolute top-[10%] left-[20%] z-20 bg-secondary text-white rounded-full w-28 h-28 flex flex-col items-center justify-center shadow-xl">
                <span class="text-3xl font-bold leading-none mb-1">50%<sub class="text-sm font-normal align-top">OFF</sub></span>
                <span class="text-[8px] uppercase text-center leading-[1.2] px-4 font-semibold tracking-wider">EN TODOS LOS ARTÍCULOS</span>
            </div>
        </div>
    </div>
    <div class="absolute bottom-12 left-1/2 -translate-x-1/2 flex gap-2 z-20">
        <div class="w-2.5 h-2.5 rounded-full bg-secondary"></div>
        <div class="w-2.5 h-2.5 rounded-full bg-outline-variant"></div>
        <div class="w-2.5 h-2.5 rounded-full bg-outline-variant"></div>
    </div>
</section>

{{-- Promotional Banners --}}
<section id="ofertas" class="py-20 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto bg-white">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 h-auto md:h-[500px]">
        <div class="relative group overflow-hidden bg-[#1B4332] h-[300px] md:h-full flex flex-col justify-center p-12">
            <img alt="New Arrivals" class="absolute right-0 bottom-0 w-[80%] h-auto object-contain object-bottom transition-transform duration-700 group-hover:scale-105 opacity-90 mix-blend-screen" src="https://html.designingmedia.com/contrive/assets/images/discount-image1.jpg">
            <div class="relative z-10 text-white flex flex-col items-start justify-center h-full max-w-[60%]">
                <p class="font-label-caps text-[10px] uppercase tracking-[0.2em] mb-4 text-white/80">NUEVAS LLEGADAS</p>
                <h2 class="font-headline-lg text-[40px] mb-8 leading-[1.1] font-bold">Obtén un <span class="text-secondary">20%</span><br>DE DESCUENTO</h2>
                    <a class="inline-flex items-center justify-center px-6 py-3 bg-secondary text-white font-button-text text-xs uppercase hover:bg-white hover:text-secondary transition-colors" href="#productos">COMPRAR AHORA</a>
                </div>
            </div>
        <div class="promo-right-stack grid grid-rows-2 gap-6 h-[600px] md:h-full">
            <div class="relative group overflow-hidden bg-[#C9A96E] flex flex-col justify-center p-10">
                <img alt="Decor" class="absolute left-0 top-1/2 -translate-y-1/2 w-[60%] h-auto object-contain transition-transform duration-700 group-hover:scale-105 opacity-90 mix-blend-multiply" src="https://html.designingmedia.com/contrive/assets/images/discount-image2.jpg">
                <div class="relative z-10 text-white flex flex-col items-end text-right h-full justify-center w-full">
                    <p class="font-label-caps text-[10px] uppercase tracking-[0.2em] mb-2 text-white/80">DECORACIÓN</p>
                    <h3 class="font-headline-md text-3xl font-bold mb-6 leading-tight text-white">Ilumina Tu<br>Espacio</h3>
                    <a class="inline-flex items-center justify-center px-6 py-3 bg-secondary text-white font-button-text text-xs uppercase hover:bg-white hover:text-secondary transition-colors" href="#productos">COMPRAR AHORA</a>
                </div>
            </div>
            <div class="relative group overflow-hidden bg-[#8B6F47] flex flex-col justify-center p-10">
                <img alt="Interior" class="absolute right-0 bottom-0 w-[60%] h-auto object-contain object-bottom transition-transform duration-700 group-hover:scale-105 opacity-90 mix-blend-screen" src="https://html.designingmedia.com/contrive/assets/images/discount-image3.jpg">
                <div class="relative z-10 text-white flex flex-col items-start h-full justify-center max-w-[60%]">
                    <p class="font-label-caps text-[10px] uppercase tracking-[0.2em] mb-2 text-white/80">INTERIOR</p>
                    <h3 class="font-headline-md text-3xl font-bold mb-6 leading-tight text-white">Elegante Mesa<br>de Madera</h3>
                    <a class="inline-flex items-center justify-center px-6 py-3 bg-secondary text-white font-button-text text-xs uppercase hover:bg-white hover:text-secondary transition-colors" href="#productos">COMPRAR AHORA</a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Why Choose Us --}}
<section id="porque-nosotros" class="py-20 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto bg-[#FAF6F0] border-t border-b border-outline-variant/30">
    <div class="grid grid-cols-1 lg:grid-cols-[1fr_2fr] gap-16 items-center">
        <div class="lg:col-span-1 border-r-0 lg:border-r border-outline-variant/30 pr-0 lg:pr-12">
            <p class="font-label-caps text-secondary text-[10px] uppercase tracking-[0.2em] mb-3">LA MEJOR ELECCIÓN</p>
            <h2 class="font-headline-md text-[36px] font-bold text-[#1c1a16] mb-4 leading-[1.2]">Por Qué Deberías<br>Elegirnos</h2>
            <p class="text-[#6B6560] text-sm font-body-md leading-relaxed">Ofrecemos una experiencia de compra excepcional con atención al cliente personalizada y soluciones a medida para tu hogar.</p>
        </div>
        <div class="lg:col-span-1 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="flex flex-col items-start">
                <div class="w-16 h-16 bg-white rounded flex items-center justify-center mb-6 shadow-sm border border-outline-variant/20"><span class="material-symbols-outlined text-secondary text-[28px]">local_shipping</span></div>
                <h3 class="font-headline-md text-lg font-bold mb-3 text-[#1c1a16]">Envío Mundial Gratuito</h3>
                <p class="text-[#6B6560] text-[13px] font-body-md leading-relaxed">Realizamos envíos a cualquier parte del mundo de forma gratuita y segura para que recibas tu pedido sin preocupaciones.</p>
            </div>
            <div class="flex flex-col items-start">
                <div class="w-16 h-16 bg-white rounded flex items-center justify-center mb-6 shadow-sm border border-outline-variant/20"><span class="material-symbols-outlined text-secondary text-[28px]">assignment_return</span></div>
                <h3 class="font-headline-md text-lg font-bold mb-3 text-[#1c1a16]">Política de Devolución Fácil</h3>
                <p class="text-[#6B6560] text-[13px] font-body-md leading-relaxed">Si no estás satisfecho con tu compra, puedes devolver el producto de manera sencilla y sin complicaciones.</p>
            </div>
            <div class="flex flex-col items-start">
                <div class="w-16 h-16 bg-white rounded flex items-center justify-center mb-6 shadow-sm border border-outline-variant/20"><span class="material-symbols-outlined text-secondary text-[28px]">credit_card</span></div>
                <h3 class="font-headline-md text-lg font-bold mb-3 text-[#1c1a16]">Pago 100% Seguro</h3>
                <p class="text-[#6B6560] text-[13px] font-body-md leading-relaxed">Utilizamos las últimas tecnologías de encriptación para que tus datos estén siempre protegidos al comprar con nosotros.</p>
            </div>
        </div>
    </div>
</section>

{{-- Popular Products --}}
<section id="productos" class="py-24 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto bg-white">
    <div class="text-center mb-16 flex flex-col items-center">
        <p class="font-label-caps text-secondary text-[10px] uppercase tracking-[0.2em] mb-3">ARTÍCULOS DESTACADOS</p>
        <h2 class="font-headline-md text-[40px] font-bold text-[#1c1a16] mb-12">Nuestros Productos Populares</h2>
        <div class="flex flex-wrap justify-center gap-10 border-b border-outline-variant/30 w-full max-w-4xl mx-auto">
            <button class="product-filter pb-4 border-b-2 border-secondary text-secondary font-button-text uppercase text-[13px] tracking-wider font-bold" data-filter="todos">TODOS</button>
            @foreach($categories as $cat)
            <button class="product-filter pb-4 border-b-2 border-transparent text-[#6B6560] hover:text-secondary font-button-text uppercase text-[13px] tracking-wider transition-colors font-semibold" data-filter="{{ $cat }}">{{ $cat }}</button>
            @endforeach
        </div>
    </div>
    <div class="product-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-6 gap-y-10 md:gap-x-8 md:gap-y-16">
        @forelse($products as $p)
        @php
        $hasDiscount = $p->discount_price
            && $p->discount_price < $p->price
            && (!$p->discount_start || $p->discount_start <= now())
            && (!$p->discount_end || $p->discount_end >= now());
        @endphp
        <div class="product-card group relative flex flex-col items-center text-center" data-category="{{ $p->category }}" data-product-id="{{ $p->id }}">
            <div onclick="openProductDetails({{ $p->id }})" class="w-full bg-[#FAF6F0] rounded-sm aspect-square mb-6 p-8 flex items-center justify-center relative overflow-hidden cursor-pointer group-hover:opacity-95 transition-opacity" title="Ver detalles de {{ $p->title }}">
                @if($p->image)
                <img alt="{{ $p->title }}" class="w-full h-full object-contain mix-blend-multiply transition-transform duration-500 group-hover:scale-105" src="{{ $p->image }}">
                @elseif($p->qr_image)
                <img alt="{{ $p->title }}" class="w-full h-full object-contain mix-blend-multiply transition-transform duration-500 group-hover:scale-105" src="{{ $p->qr_image }}">
                @else
                <div class="flex flex-col items-center justify-center text-gray-300"><span class="material-symbols-outlined text-5xl">image_not_supported</span><p class="text-xs mt-1">Sin imagen</p></div>
                @endif
                @if($hasDiscount)
                <div class="absolute top-4 left-4 bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">SALE</div>
                @endif
            </div>
            <h3 class="font-headline-md text-[15px] font-bold text-[#1c1a16] mb-2 w-full text-left">{{ $p->title }}</h3>
            <div class="flex gap-3 items-center w-full justify-start">
                @if($hasDiscount)
                <span class="text-secondary font-bold font-headline-md text-sm">${{ number_format($p->discount_price, 2) }}</span>
                <span class="text-outline text-xs line-through">${{ number_format($p->price, 2) }}</span>
                @else
                <span class="text-secondary font-bold font-headline-md text-sm">${{ number_format($p->price, 2) }}</span>
                @endif
            </div>
            <div class="mt-4 w-full flex gap-2">
                <a href="https://wa.me/59168529065?text={{ urlencode('Hola, quiero información sobre "' . $p->title . '"') }}" target="_blank" rel="noopener" title="Consultar por WhatsApp" class="flex-shrink-0 inline-flex items-center justify-center w-[46px] bg-[#25D366] text-white rounded-sm hover:opacity-90 hover:scale-105 transition-all duration-200 cursor-pointer">
                    <svg viewBox="0 0 24 24" fill="white" class="w-5 h-5" aria-hidden="true">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                </a>
                <button onclick="addToCart({{ $p->id }})" class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3 bg-primary text-white font-button-text text-xs uppercase tracking-wider hover:bg-secondary transition-colors rounded-sm cursor-pointer">
                    <span class="material-symbols-outlined text-[16px]">add_shopping_cart</span>
                    Agregar al Carrito
                </button>
            </div>
        </div>
        @empty
        <p class="col-span-full text-center text-outline py-12">No hay productos disponibles por el momento.</p>
        @endforelse
    </div>
</section>

{{-- Stats & About Us --}}
<section id="nosotros" class="w-full bg-[#1B4332] py-24 text-white relative">
    <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
        <div class="relative order-2 lg:order-1 flex flex-col gap-8">
            <img alt="Interior Design" class="w-full max-w-[500px] h-auto object-cover border-[12px] border-white/10" src="https://html.designingmedia.com/contrive/assets/images/categories-image1.jpg">
            <div class="grid grid-cols-3 gap-6 max-w-[500px]">
                <div><p class="font-display-xl text-[40px] font-bold mb-1 leading-none">23<span class="text-secondary">+</span></p><p class="text-[11px] text-white/70 tracking-wide">Años de Experiencia</p></div>
                <div><p class="font-display-xl text-[40px] font-bold mb-1 leading-none">100<span class="text-secondary">%</span></p><p class="text-[11px] text-white/70 tracking-wide">Clientes Satisfechos</p></div>
                <div><p class="font-display-xl text-[40px] font-bold mb-1 leading-none">30<span class="text-secondary">k+</span></p><p class="text-[11px] text-white/70 tracking-wide">Artículos Vendidos</p></div>
            </div>
        </div>
        <div class="flex flex-col justify-center order-1 lg:order-2">
            <p class="font-label-caps text-[10px] uppercase tracking-[0.2em] mb-4 text-white/70">SOBRE NOSOTROS</p>
            <h2 class="font-headline-lg text-[40px] lg:text-[48px] mb-6 leading-[1.1] font-bold">Creando el Espacio de Tus Sueños con Pasión</h2>
            <p class="font-body-md text-white/70 mb-10 max-w-lg leading-relaxed text-sm">Con más de dos décadas de experiencia, nos dedicamos a transformar espacios con muebles de alta calidad que combinan diseño, funcionalidad y confort para crear el hogar que siempre soñaste.</p>
            <a class="inline-flex items-center justify-center px-8 py-3 bg-secondary text-white font-button-text text-xs uppercase hover:bg-white hover:text-secondary transition-colors w-fit mb-12" href="#">LEER MÁS</a>
            <div class="relative aspect-video w-full max-w-[500px] bg-black/20 overflow-hidden group cursor-pointer mt-4 border border-white/10">
                <div class="absolute inset-0 bg-gradient-to-br from-[#1A2624] to-[#0A1211] flex items-center justify-center overflow-hidden">
                    <div class="w-[150%] h-[150%] border border-white/5 rounded-full absolute mix-blend-overlay"></div>
                    <div class="w-[120%] h-[120%] border border-white/5 rounded-full absolute mix-blend-overlay"></div>
                    <div class="w-[90%] h-[90%] border border-white/5 rounded-full absolute mix-blend-overlay"></div>
                    <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(255,255,255,0.1)_0%,transparent_70%)]"></div>
                </div>
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-2xl group-hover:scale-110 transition-transform duration-300">
                        <span class="material-symbols-outlined text-secondary text-3xl ml-1">play_arrow</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Shop by Categories --}}
<section id="categorias" class="py-24 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto text-center bg-[#FDF8F0]">
    <p class="font-label-caps text-secondary text-[10px] uppercase tracking-[0.2em] mb-3">CATEGORÍAS</p>
    <h2 class="font-headline-md text-[40px] font-bold text-[#1c1a16] mb-16">Comprar Por Categorías</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 max-w-6xl mx-auto">
        @php
        $categorias = [
            ['name' => 'Esenciales de Sala de Estar', 'img' => 'https://html.designingmedia.com/contrive/assets/images/categories-image1.jpg'],
            ['name' => 'Retiros de Dormitorio', 'img' => 'https://html.designingmedia.com/contrive/assets/images/categories-image2.jpg'],
            ['name' => 'Comedor y Entretenimiento', 'img' => 'https://html.designingmedia.com/contrive/assets/images/categories-image3.jpg'],
            ['name' => 'Soluciones de Oficina en Casa', 'img' => 'https://html.designingmedia.com/contrive/assets/images/categories-image4.jpg'],
        ];
        @endphp
        @foreach($categorias as $cat)
        <a class="group block text-center cursor-pointer" href="#productos" onclick="scrollToCategory('{{ $cat['name'] }}')">
            <div class="relative overflow-hidden rounded-sm mb-6 aspect-[3/4] bg-[#FAF6F0]">
                <img alt="{{ $cat['name'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ $cat['img'] }}">
                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition-colors duration-300 flex items-center justify-center">
                    <span class="material-symbols-outlined text-white text-[32px] opacity-0 group-hover:opacity-100 transition-opacity duration-300 drop-shadow-lg">arrow_forward</span>
                </div>
            </div>
            <h3 class="font-headline-md text-[15px] font-bold text-[#1c1a16]">{{ $cat['name'] }}</h3>
        </a>
        @endforeach
    </div>
</section>

{{-- Limited Time Offer --}}
<section id="oferta-especial" class="w-full bg-[#FAF6F0] py-20 relative overflow-hidden">
    <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
        <div class="z-10 order-2 md:order-1 py-10">
            <p class="font-label-caps text-secondary text-[10px] uppercase tracking-[0.2em] mb-4">OFERTA ESPECIAL</p>
            <h2 class="font-display-xl text-[48px] lg:text-[56px] text-[#1c1a16] leading-[1.1] mb-6 font-bold">¡Oferta por Tiempo Limitado!</h2>
            <p class="font-body-md text-[#6B6560] text-lg mb-10">¡Ahorra Hasta un <span class="text-secondary font-bold">30%</span> en Muebles Seleccionados!</p>
            <a class="inline-flex items-center justify-center px-8 py-4 bg-secondary text-white font-button-text text-xs uppercase hover:bg-secondary-container transition-colors" href="#productos">COMPRAR AHORA</a>
        </div>
        <div class="relative w-full h-[400px] md:h-full order-1 md:order-2">
            <img alt="Living Room Setup" class="absolute inset-0 w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCZ7lGqrYcADAuFbvPMfbC_psnJuVzk9JC_Cs60ALoRYR2QobDLF9V8sr4xO61jssozPvZCJ6ux9Phf5efC7Oh5DleB2fn03m34bKkH7vdYYLS69D4qrHgb9SZbaplYfKCvpdXDR1nEjsT61JS_95l3DtxiEwY7b7aQqFKFw_Sn8JPySYwelhSQJyCHJ80hpZsh4mUnd0MEatXrxPlFMY0dXxKmJnaWGfAVW_Hy8rIA1UIy-P3d4m_etj1KgI1g6H551szjbCRdvdC7">
        </div>
    </div>
</section>

{{-- Testimonials --}}
<section id="testimonios" class="py-24 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto text-center bg-white">
    <p class="font-label-caps text-secondary text-[10px] uppercase tracking-[0.2em] mb-3">TESTIMONIOS</p>
    <h2 class="font-headline-md text-[40px] font-bold text-[#1c1a16] mb-16">Nuestros Clientes Opinan</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
        <div class="testimonial-card bg-white border border-outline-variant/30 rounded-sm p-6 md:p-12 text-left relative">
            <span class="font-serif text-[80px] text-[#E8DFD0] leading-none absolute top-6 left-6 md:top-8 md:left-8">“</span>
            <p class="font-body-md text-[#6B6560] text-[15px] mb-10 leading-relaxed relative z-10 mt-8">Compré un sofá para mi sala y la calidad superó mis expectativas. El servicio al cliente fue excepcional y la entrega llegó antes de lo esperado. Totalmente recomendado.</p>
            <div class="flex items-center gap-4">
                <img alt="Client 1" class="w-14 h-14 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCqNejfS2LMealMpgZOfIDuyvbdRPc7YmgdAkk9NnjeU6ik1KKaqsYbZb5vtFqKsfwVw603brSZCmstkIvPk5xG8zOzv7S5lHOIW2nvvXJke0uOOzu6dSRaLnf8d4w_jxgRoJNfW12f9vDmmSzGANxAoj4EfYqVup4sPLx1awccoimCEKg_0WlJbgrwoR7Vtt6GfoxVrqC9WwCuJy2QQFaDmcgqX3Oa8iYDEVTH5qUugQ9O5lwuwAoCTqOAYFXKhnHMi19G-tAX3UIc">
                <div>
                    <div class="flex text-[#C9A96E] text-sm mb-1">
                        <span class="material-symbols-outlined text-[16px] font-bold">star</span>
                        <span class="material-symbols-outlined text-[16px] font-bold">star</span>
                        <span class="material-symbols-outlined text-[16px] font-bold">star</span>
                        <span class="material-symbols-outlined text-[16px] font-bold">star</span>
                        <span class="material-symbols-outlined text-[16px] font-bold">star_half</span>
                    </div>
                    <h4 class="font-bold text-[#1c1a16] text-[15px]">Nourth Reough</h4>
                    <p class="text-[11px] text-[#9a9490]">Cliente Feliz</p>
                </div>
            </div>
        </div>
        <div class="testimonial-card bg-white border border-outline-variant/30 rounded-sm p-6 md:p-12 text-left relative shadow-[0_10px_40px_-15px_rgba(0,0,0,0.05)] md:scale-105 z-10">
            <span class="font-serif text-[80px] text-[#E8DFD0] leading-none absolute top-8 left-8">“</span>
            <p class="font-body-md text-[#6B6560] text-[15px] mb-10 leading-relaxed relative z-10 mt-8">Los muebles que adquirí transformaron por completo mi espacio de trabajo. El diseño es moderno y la durabilidad es increíble. Sin duda volveré a comprar aquí.</p>
            <div class="flex items-center gap-4">
                <img alt="Client 2" class="w-14 h-14 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBmSyw9NXM04g-ESa3C4yfeqGR5OrsICICSu369TxF32Ajghdco26C5RNIj9Yv5PmlkiDSpsbUrRyqx61CA76nJHmXvl4Mi4uDDMvxDVVRorAKs7QTv9mJcV9KEKNeyUGPB1ZyGuIaUG3T2-fe85UMZLHn1UyLkdyt5gh9Cv3vgUx7QFIoyRjMmh1poR-URsgDxrBO_NYHpA3VkE5dveXF5mNrDwdVY2B9PXplE5pxi3MgNgrEWpDwY0o9vhPa2n-SWBFNi7I6n2AqH">
                <div>
                    <div class="flex text-[#C9A96E] text-sm mb-1">
                        <span class="material-symbols-outlined text-[16px] font-bold">star</span>
                        <span class="material-symbols-outlined text-[16px] font-bold">star</span>
                        <span class="material-symbols-outlined text-[16px] font-bold">star</span>
                        <span class="material-symbols-outlined text-[16px] font-bold">star</span>
                        <span class="material-symbols-outlined text-[16px] font-bold">star</span>
                    </div>
                    <h4 class="font-bold text-[#1c1a16] text-[15px]">Kevin Andrew</h4>
                    <p class="text-[11px] text-[#9a9490]">Cliente Feliz</p>
                </div>
            </div>
        </div>
        <div class="testimonial-card bg-white border border-outline-variant/30 rounded-sm p-6 md:p-12 text-left relative">
            <span class="font-serif text-[80px] text-[#E8DFD0] leading-none absolute top-8 left-8">“</span>
            <p class="font-body-md text-[#6B6560] text-[15px] mb-10 leading-relaxed relative z-10 mt-8">Excelente relación calidad-precio. El equipo fue muy amable al ayudarme a elegir las piezas perfectas para mi dormitorio. Mi hogar se siente como un catálogo.</p>
            <div class="flex items-center gap-4">
                <img alt="Client 3" class="w-14 h-14 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAfly6Nq0WeijVIt9STqkqYF-lri_6NT2GKqnWW4g9M4sPXqNX4kFaBN6aCe1dY6CvtZH8RjXsX7p9qaesVHD-IPkEuglOkTe9cvUksDEmbxowIU7ZCh-QlUHEsCM797vntZEc3u9Zygj8XCX11U7fCoE_xOwO1G-3F0_zr-0hMBqowwpQNe-vKxWHXzSnk6XO-X2eBUAsK9MIORFFrJQbc-0P_8tX13fxW3F7bGTMgsg1mMmeJGptgHTMcf7iOEQDm0d7gWvzile_W">
                <div>
                    <div class="flex text-[#C9A96E] text-sm mb-1">
                        <span class="material-symbols-outlined text-[16px] font-bold">star</span>
                        <span class="material-symbols-outlined text-[16px] font-bold">star</span>
                        <span class="material-symbols-outlined text-[16px] font-bold">star</span>
                        <span class="material-symbols-outlined text-[16px] font-bold">star</span>
                        <span class="material-symbols-outlined text-[16px] font-bold">star_border</span>
                    </div>
                    <h4 class="font-bold text-[#1c1a16] text-[15px]">Peri James</h4>
                    <p class="text-[11px] text-[#9a9490]">Cliente Feliz</p>
                </div>
            </div>
        </div>
    </div>
    <div class="flex justify-center gap-2 mt-12">
        <div class="w-2.5 h-2.5 rounded-full bg-secondary"></div>
        <div class="w-2.5 h-2.5 rounded-full bg-outline-variant"></div>
        <div class="w-2.5 h-2.5 rounded-full bg-outline-variant"></div>
    </div>
</section>

{{-- Latest Blog Posts --}}
<section id="blog" class="py-24 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto bg-[#FDF8F0]">
    <div class="text-center mb-16">
        <p class="font-label-caps text-secondary text-[10px] uppercase tracking-[0.2em] mb-3">NOTICIAS Y ARTÍCULOS</p>
        <h2 class="font-headline-md text-[40px] font-bold text-[#1c1a16]">Nuestras Últimas Publicaciones</h2>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @php
        $blogs = [
            ['title' => '10 Consejos para Elegir el Sofá Perfecto para tu Sala', 'desc' => 'Descubre cómo elegir el sofá ideal que se adapte a tu estilo y espacio, combinando comodidad y diseño.', 'date' => 'NOV 28, 2024', 'img' => 'https://html.designingmedia.com/contrive/assets/images/article-image1.jpg'],
            ['title' => 'Transforma tu Espacio: Las Últimas Tendencias en Muebles', 'desc' => 'Explora las tendencias más recientes en mobiliario que están definiendo el diseño de interiores este año.', 'date' => 'MAY 15, 2024', 'img' => 'https://html.designingmedia.com/contrive/assets/images/article-image2.jpg'],
            ['title' => 'Cómo Tomar Decisiones Ecológicas para tu Hogar', 'desc' => 'Aprende a elegir muebles sostenibles y materiales eco-friendly para crear un hogar más responsable.', 'date' => 'DEC 14, 2024', 'img' => 'https://html.designingmedia.com/contrive/assets/images/article-image3.jpg'],
        ];
        @endphp
        @foreach($blogs as $blog)
        <article class="group rounded-sm overflow-hidden bg-white">
            <div class="relative h-64 overflow-hidden">
                <img alt="Blog" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ $blog['img'] }}">
                <div class="absolute bottom-4 left-4 bg-white px-3 py-1.5 text-[10px] font-bold text-[#1c1a16] rounded-sm tracking-wider uppercase">{{ $blog['date'] }}</div>
            </div>
            <div class="pt-6 pb-2">
                <h3 class="font-headline-md text-xl font-bold mb-3 text-[#1c1a16] group-hover:text-secondary transition-colors cursor-pointer leading-snug">{!! $blog['title'] !!}</h3>
                <p class="font-body-md text-[#6B6560] text-[14px] leading-relaxed">{!! $blog['desc'] !!}</p>
            </div>
        </article>
        @endforeach
    </div>
</section>

{{-- Newsletter Subscription --}}
<section id="newsletter" class="w-full bg-secondary py-20 relative overflow-hidden">
    <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop grid grid-cols-1 md:grid-cols-[1fr_1.5fr] gap-12 items-center">
        <div class="relative z-10 hidden md:flex items-end justify-start h-[300px]">
            <img alt="Newsletter Chair" class="absolute -bottom-20 left-0 w-[120%] max-w-[500px] h-auto object-contain mix-blend-multiply" src="https://html.designingmedia.com/contrive/assets/images/update-image.png">
        </div>
        <div class="text-white relative z-10 w-full max-w-xl mx-auto md:mx-0">
            <p class="font-label-caps text-[10px] uppercase tracking-[0.2em] mb-4 text-white/80">SUSCRIPCIÓN AL BOLETÍN</p>
            <h2 class="font-headline-lg text-[36px] lg:text-[44px] mb-8 leading-tight font-bold">Recibe la Última Actualización en tu Bandeja de Entrada</h2>
            <form class="newsletter-form flex w-full bg-white rounded-sm overflow-hidden p-1 shadow-lg">
                <input class="px-6 py-4 bg-transparent w-full text-[#1c1a16] focus:outline-none placeholder-[#999999] text-[15px]" placeholder="Ingresa tu Dirección de Correo" type="email">
                <button class="px-8 py-4 bg-[#1B4332] text-white font-button-text text-sm uppercase hover:bg-primary transition-colors whitespace-nowrap" type="submit">SUSCRIBIRSE</button>
            </form>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
document.querySelectorAll('.product-filter').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.product-filter').forEach(b => {
            b.classList.remove('border-secondary', 'text-secondary', 'font-bold');
            b.classList.add('border-transparent', 'text-[#6B6560]', 'font-semibold');
        });
        btn.classList.add('border-secondary', 'text-secondary', 'font-bold');
        btn.classList.remove('border-transparent', 'text-[#6B6560]', 'font-semibold');
        const filter = btn.dataset.filter;
        document.querySelectorAll('.product-card').forEach(card => {
            const show = filter === 'todos' || card.dataset.category === filter;
            card.style.display = show ? '' : 'none';
        });
    });
});

document.querySelectorAll('.newsletter-form').forEach(form => {
    form.addEventListener('submit', e => {
        e.preventDefault();
        showCartToast('¡Suscripción exitosa! Pronto recibirás novedades');
    });
});
</script>
@endsection
