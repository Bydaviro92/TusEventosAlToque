<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#f7f6f2">
        <meta name="description" content="Encuentra festivales, fiestas y planes inolvidables por toda España.">
        <title>@yield('title', 'Planazo — eventos que merecen el viaje')</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#f7f6f2] font-sans text-[#20231f] antialiased">
        <div class="border-b border-[#e8e6df] bg-[#f2f0e9] px-5 py-2 text-center text-xs font-medium tracking-wide text-[#686b63]">
            Selección de eventos 2027 <span class="px-1 text-[#d3a817]">•</span> Confirma fechas y entradas en las webs oficiales
        </div>

        <header class="relative z-10 border-b border-[#e8e6df] bg-[#f7f6f2]">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-5 py-5 sm:px-8">
                <a href="{{ route('events.index') }}" class="flex items-center gap-2.5" aria-label="Planazo, ir al inicio">
                    <span class="flex size-9 items-center justify-center rounded-xl bg-[#f3c83c] text-lg font-black text-[#20231f]">P</span>
                    <span class="text-xl font-extrabold tracking-[-0.06em]">planazo<span class="text-[#d5a900]">.</span></span>
                </a>

                <nav class="hidden items-center gap-8 text-sm font-semibold text-[#686b63] md:flex" aria-label="Navegación principal">
                    <a href="{{ route('events.index') }}#eventos" class="transition hover:text-[#20231f]">Explorar eventos</a>
                    <a href="{{ route('events.index') }}#como-funciona" class="transition hover:text-[#20231f]">Cómo funciona</a>
                </nav>

                <a href="{{ route('events.index') }}#agenda" class="rounded-full bg-[#20231f] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#383d37]">
                    Encuentra tu plan <span aria-hidden="true" class="ml-1">↗</span>
                </a>
            </div>
        </header>

        <main>
            @yield('content')
        </main>

        <footer class="border-t border-[#e8e6df] bg-[#f2f0e9]">
            <div class="mx-auto flex max-w-7xl flex-col gap-3 px-5 py-8 text-sm text-[#686b63] sm:flex-row sm:items-center sm:justify-between sm:px-8">
                <a href="{{ route('events.index') }}" class="font-extrabold tracking-[-0.05em] text-[#20231f]">planazo<span class="text-[#d5a900]">.</span></a>
                <p>Buenos planes, mejor informados. Comprueba siempre los detalles con la organización.</p>
                <span>Hecho para salir más.</span>
            </div>
        </footer>
    </body>
</html>
