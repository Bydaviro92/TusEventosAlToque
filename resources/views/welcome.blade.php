@extends('layouts.app')

@section('title', 'Planazo — encuentra eventos por toda España')

@section('content')
    <section class="overflow-hidden">
        <div class="mx-auto max-w-7xl px-5 pb-12 pt-14 sm:px-8 sm:pb-16 sm:pt-20 lg:pb-20 lg:pt-24">
            <div class="max-w-4xl">
                <p class="mb-5 flex items-center gap-2 text-xs font-bold uppercase tracking-[0.2em] text-[#8c7118]">
                    <span class="size-2 rounded-full bg-[#f3c83c]"></span>
                    Tu agenda de eventos en España
                </p>
                <h1 class="max-w-3xl text-5xl font-extrabold leading-[0.98] tracking-[-0.065em] sm:text-7xl lg:text-[5.5rem]">
                    Hay un plan<br class="hidden sm:block"> esperándote <span class="font-serif font-medium italic text-[#c49d20]">ahí fuera.</span>
                </h1>
                <p class="mt-6 max-w-xl text-base leading-7 text-[#686b63] sm:text-lg">
                    Festivales, fiestas y tradiciones de todo el país. Encuentra el tuyo y ve con todo lo que necesitas saber.
                </p>
            </div>

            <form id="agenda" action="{{ route('events.index') }}" method="get" class="mt-10 grid gap-3 rounded-3xl border border-[#e8e6df] bg-white p-3 shadow-[0_18px_55px_-38px_rgba(32,35,31,0.28)] md:grid-cols-[1.4fr_1fr_1fr_auto] md:items-end md:gap-2 md:rounded-full md:p-2.5">
                <label class="flex flex-col gap-1 px-4 py-2">
                    <span class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#92938c]">¿Qué te apetece?</span>
                    <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Evento, ciudad o destino" class="w-full border-0 bg-transparent p-0 text-sm font-medium text-[#20231f] outline-none placeholder:text-[#a6a69f] focus:ring-0">
                </label>
                <label class="flex flex-col gap-1 border-t border-[#eeece6] px-4 py-3 md:border-l md:border-t-0 md:py-2">
                    <span class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#92938c]">Tipo de plan</span>
                    <select name="category" class="w-full border-0 bg-transparent p-0 text-sm font-medium text-[#20231f] outline-none focus:ring-0">
                        <option value="">Todas las categorías</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category }}" @selected($filters['category'] === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="flex flex-col gap-1 border-t border-[#eeece6] px-4 py-3 md:border-l md:border-t-0 md:py-2">
                    <span class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#92938c]">¿Cuándo?</span>
                    <select name="month" class="w-full border-0 bg-transparent p-0 text-sm font-medium text-[#20231f] outline-none focus:ring-0">
                        <option value="">Cualquier mes</option>
                        @foreach ($months as $number => $monthName)
                            <option value="{{ $number }}" @selected($filters['month'] === $number)>{{ $monthName }} 2027</option>
                        @endforeach
                    </select>
                </label>
                <button type="submit" class="flex min-h-12 items-center justify-center gap-2 rounded-full bg-[#f3c83c] px-7 text-sm font-bold text-[#20231f] transition hover:bg-[#e8bb2f]">
                    <span aria-hidden="true">⌕</span> Buscar planes
                </button>
            </form>

            @if (! $hasFilters)
                <div class="mt-12 flex flex-wrap items-center gap-x-3 gap-y-2 text-xs text-[#777970]">
                    <span class="font-semibold text-[#20231f]">Para empezar:</span>
                    <a href="{{ route('events.index', ['category' => 'Música']) }}#agenda" class="rounded-full border border-[#e3e1d9] px-3 py-1.5 transition hover:border-[#c49d20] hover:text-[#20231f]">Música</a>
                    <a href="{{ route('events.index', ['category' => 'Tradición']) }}#agenda" class="rounded-full border border-[#e3e1d9] px-3 py-1.5 transition hover:border-[#c49d20] hover:text-[#20231f]">Tradición</a>
                    <a href="{{ route('events.index', ['month' => 7]) }}#agenda" class="rounded-full border border-[#e3e1d9] px-3 py-1.5 transition hover:border-[#c49d20] hover:text-[#20231f]">Verano</a>
                    <span class="ml-auto hidden text-xs text-[#92938c] sm:inline">Una buena excusa para conocer otro lugar ↗</span>
                </div>
            @endif
        </div>
    </section>

    @if (! $hasFilters)
        <section class="mx-auto max-w-7xl px-5 pb-14 sm:px-8 sm:pb-20">
            <div class="group relative block min-h-[360px] overflow-hidden rounded-[2rem] bg-[#292d27] sm:min-h-[440px]">
                <img src="{{ $featuredEvent['image'] }}" alt="{{ $featuredEvent['name'] }} en {{ $featuredEvent['city'] }}" class="absolute inset-0 size-full object-cover opacity-65 transition duration-700 group-hover:scale-[1.03]">
                <div class="absolute inset-0 bg-gradient-to-r from-[#171a17]/90 via-[#171a17]/55 to-transparent"></div>
                <div class="relative flex min-h-[360px] max-w-2xl flex-col items-start justify-end p-7 text-white sm:min-h-[440px] sm:p-12 lg:p-16">
                    <span class="mb-5 rounded-full border border-white/30 bg-white/10 px-3.5 py-1.5 text-xs font-semibold backdrop-blur-sm">EL PLAN QUE TODO EL MUNDO CONOCE</span>
                    <p class="text-sm font-semibold text-white/75">{{ $featuredEvent['date'] }} <span class="px-1">·</span> {{ $featuredEvent['city'] }}</p>
                    <h2 class="mt-2 text-4xl font-extrabold tracking-[-0.06em] sm:text-6xl">
                        <a href="{{ route('events.show', $featuredEvent['slug']) }}" class="focus-visible:rounded-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-white">{{ $featuredEvent['name'] }}</a>
                    </h2>
                    <p class="mt-4 max-w-lg text-sm leading-6 text-white/80 sm:text-base">{{ $featuredEvent['description'] }}</p>
                    <a href="{{ route('events.show', $featuredEvent['slug']) }}" class="mt-7 inline-flex items-center gap-3 rounded-full bg-[#f3c83c] px-5 py-3 text-sm font-bold text-[#20231f] transition group-hover:bg-white">
                        Descubre el evento <span aria-hidden="true">↗</span>
                    </a>
                </div>
                <span class="absolute right-7 top-7 hidden rounded-full bg-white/90 px-4 py-2 text-xs font-bold text-[#20231f] sm:block">{{ $featuredEvent['category'] }}</span>
                <a href="{{ $featuredEvent['image_source'] }}" target="_blank" rel="noopener noreferrer" class="absolute bottom-4 right-4 rounded-full bg-black/55 px-3 py-1.5 text-[10px] font-medium text-white/90 backdrop-blur-sm">Foto: {{ $featuredEvent['image_credit'] }} ↗</a>
            </div>
        </section>
    @endif

    <section id="eventos" class="mx-auto max-w-7xl px-5 pb-20 sm:px-8 sm:pb-28">
        <div class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="mb-2 text-xs font-bold uppercase tracking-[0.18em] text-[#8c7118]">{{ $hasFilters ? 'Tu búsqueda' : 'Apunta estas fechas' }}</p>
                <h2 class="text-3xl font-extrabold tracking-[-0.055em] sm:text-4xl" id="agenda-titulo">
                    {{ $hasFilters ? 'Planes para ti' : 'Lo bueno pasa todo el año.' }}
                </h2>
            </div>
            <p class="text-sm text-[#777970]">{{ $events->count() }} {{ $events->count() === 1 ? 'evento' : 'eventos' }} <span class="text-[#c49d20]">·</span> España</p>
        </div>

        @if ($events->isNotEmpty())
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($events as $event)
                    <article class="event-card group overflow-hidden rounded-[1.5rem] border border-[#e8e6df] bg-white">
                        <div class="relative h-56 overflow-hidden bg-[#e9e6dc]">
                            <a href="{{ $event['image_source'] }}" target="_blank" rel="noopener noreferrer" class="block size-full" aria-label="Ver fuente y crédito de la imagen de {{ $event['name'] }}">
                                <img src="{{ $event['image'] }}" alt="{{ $event['name'] }} en {{ $event['city'] }}" class="size-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
                                <span class="absolute bottom-3 left-3 rounded-full bg-black/60 px-3 py-1.5 text-[10px] font-medium text-white/90 backdrop-blur-sm">Foto: {{ $event['image_credit'] }} ↗</span>
                            </a>
                            <span class="absolute left-4 top-4 rounded-full bg-white/90 px-3 py-1.5 text-[11px] font-bold text-[#30332e] backdrop-blur-sm">{{ $event['category'] }}</span>
                            <a href="{{ route('events.show', $event['slug']) }}" class="absolute right-4 top-4 flex size-9 items-center justify-center rounded-full bg-white/90 text-lg text-[#20231f] transition group-hover:bg-[#f3c83c]" aria-label="Ver {{ $event['name'] }}">↗</a>
                        </div>
                        <a href="{{ route('events.show', $event['slug']) }}" class="block p-5 sm:p-6">
                            <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#8c7118]">{{ $event['date'] }}</p>
                            <h3 class="mt-2 text-xl font-extrabold tracking-[-0.04em]">{{ $event['name'] }}</h3>
                            <p class="mt-1 text-sm text-[#777970]">{{ $event['city'] }} <span class="px-1 text-[#c49d20]">·</span> {{ $event['region'] }}</p>
                            <p class="mt-4 line-clamp-2 text-sm leading-6 text-[#686b63]">{{ $event['description'] }}</p>
                            <div class="mt-5 flex items-center justify-between border-t border-[#eeece6] pt-4 text-xs font-semibold text-[#686b63]">
                                <span>{{ $event['price'] }}</span>
                                <span class="text-[#20231f] group-hover:text-[#8c7118]">Ver detalles <span aria-hidden="true">→</span></span>
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>
        @else
            <div class="rounded-[1.5rem] border border-dashed border-[#d8d5cb] bg-white/60 px-6 py-16 text-center">
                <span class="text-3xl" aria-hidden="true">🔎</span>
                <h3 class="mt-4 text-xl font-bold tracking-tight">No encontramos ese plan (todavía).</h3>
                <p class="mt-2 text-sm text-[#777970]">Prueba con otra ciudad, categoría o mes.</p>
                <a href="{{ route('events.index') }}#agenda" class="mt-6 inline-flex rounded-full bg-[#20231f] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#383d37]">Ver todos los eventos</a>
            </div>
        @endif
    </section>

    <section id="como-funciona" class="border-y border-[#e8e6df] bg-[#efede5]">
        <div class="mx-auto grid max-w-7xl gap-10 px-5 py-14 sm:px-8 sm:py-20 md:grid-cols-[0.8fr_1.2fr] md:items-center">
            <div>
                <p class="mb-3 text-xs font-bold uppercase tracking-[0.18em] text-[#8c7118]">Menos pestañas abiertas</p>
                <h2 class="text-3xl font-extrabold leading-tight tracking-[-0.055em] sm:text-4xl">El plan empieza<br>antes de salir.</h2>
            </div>
            <div class="grid gap-7 sm:grid-cols-3">
                <div>
                    <span class="text-2xl font-black text-[#c49d20]">01</span>
                    <h3 class="mt-3 font-bold">Encuentra tu rollo</h3>
                    <p class="mt-2 text-sm leading-6 text-[#686b63]">Filtra por tipo de evento, fecha o destino.</p>
                </div>
                <div>
                    <span class="text-2xl font-black text-[#c49d20]">02</span>
                    <h3 class="mt-3 font-bold">Ve con contexto</h3>
                    <p class="mt-2 text-sm leading-6 text-[#686b63]">Conoce lo importante y guarda nuestros consejos.</p>
                </div>
                <div>
                    <span class="text-2xl font-black text-[#c49d20]">03</span>
                    <h3 class="mt-3 font-bold">Compra con confianza</h3>
                    <p class="mt-2 text-sm leading-6 text-[#686b63]">Te llevamos a la información y venta oficiales.</p>
                </div>
            </div>
        </div>
    </section>

    <div class="mx-auto max-w-7xl px-5 py-5 text-center text-xs leading-5 text-[#92938c] sm:px-8">
        Selección de eventos y fiestas recurrentes, no un listado exhaustivo. Las fechas provisionales pueden cambiar: confirma programación, precios, accesos y entradas con la organización oficial.
    </div>
@endsection
