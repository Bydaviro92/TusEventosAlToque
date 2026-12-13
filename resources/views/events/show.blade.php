@extends('layouts.app')

@section('title', $event['name'].' — Planazo')

@section('content')
    <div class="mx-auto max-w-7xl px-5 py-8 sm:px-8 sm:py-10">
        <a href="{{ route('events.index') }}#eventos" class="inline-flex items-center gap-2 text-sm font-semibold text-[#686b63] transition hover:text-[#20231f]">
            <span aria-hidden="true">←</span> Volver a todos los eventos
        </a>

        <section class="mt-7 grid overflow-hidden rounded-[2rem] border border-[#e8e6df] bg-white lg:grid-cols-[1.05fr_0.95fr]">
            <div class="relative min-h-[300px] bg-[#e9e6dc] sm:min-h-[420px] lg:min-h-[560px]">
                <img src="{{ $event['image'] }}" alt="{{ $event['name'] }} en {{ $event['city'] }}" class="absolute inset-0 size-full object-cover">
                <span class="absolute left-5 top-5 rounded-full bg-white/90 px-4 py-2 text-xs font-bold text-[#30332e] backdrop-blur-sm sm:left-7 sm:top-7">{{ $event['category'] }}</span>
                <a href="{{ $event['image_source'] }}" target="_blank" rel="noopener noreferrer" class="absolute bottom-4 left-4 rounded-full bg-black/60 px-3 py-1.5 text-[10px] font-medium text-white/90 backdrop-blur-sm">Foto: {{ $event['image_credit'] }} ↗</a>
            </div>
            <div class="flex flex-col justify-center p-6 sm:p-10 lg:p-12">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#8c7118]">{{ $event['date'] }}</p>
                <p class="mt-2 text-xs leading-5 text-[#777970]">{{ $event['date_note'] }}</p>
                <h1 class="mt-3 text-4xl font-extrabold leading-[1.02] tracking-[-0.06em] sm:text-5xl">{{ $event['name'] }}</h1>
                <p class="mt-4 text-base font-medium text-[#686b63]">{{ $event['city'] }} <span class="px-1 text-[#c49d20]">·</span> {{ $event['region'] }}</p>
                <p class="mt-6 leading-7 text-[#555951]">{{ $event['description'] }}</p>

                <dl class="mt-8 grid grid-cols-1 gap-4 border-y border-[#eeece6] py-5 sm:grid-cols-2">
                    <div>
                        <dt class="text-[11px] font-bold uppercase tracking-[0.13em] text-[#92938c]">Dónde</dt>
                        <dd class="mt-1.5 text-sm font-semibold">{{ $event['venue'] }}</dd>
                    </div>
                    <div>
                        <dt class="text-[11px] font-bold uppercase tracking-[0.13em] text-[#92938c]">Entradas y acceso</dt>
                        <dd class="mt-1.5 text-sm font-semibold">{{ $event['price'] }}</dd>
                    </div>
                </dl>

                <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ $event['ticket_url'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-full bg-[#f3c83c] px-6 text-sm font-bold text-[#20231f] transition hover:bg-[#e8bb2f]">
                        {{ $event['ticket_label'] }} <span aria-hidden="true">↗</span>
                    </a>
                    <a href="{{ $event['official_url'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-full border border-[#dedbd2] px-6 text-sm font-semibold text-[#30332e] transition hover:border-[#20231f]">
                        Web del evento <span aria-hidden="true">↗</span>
                    </a>
                </div>
                <p class="mt-4 text-xs leading-5 text-[#92938c]">Abres la web de la organización en una pestaña nueva. Comprueba allí fechas, disponibilidad y condiciones antes de comprar.</p>
            </div>
        </section>

        <section class="grid gap-8 py-12 sm:py-16 lg:grid-cols-[0.7fr_1.3fr]">
            <div>
                <p class="mb-3 text-xs font-bold uppercase tracking-[0.18em] text-[#8c7118]">La experiencia</p>
                <h2 class="text-3xl font-extrabold tracking-[-0.055em]">Lo que no te<br class="hidden sm:block"> quieres perder.</h2>
            </div>
            <div class="grid gap-3 sm:grid-cols-3">
                @foreach ($event['highlights'] as $highlight)
                    <div class="flex min-h-32 items-start gap-3 rounded-2xl border border-[#e8e6df] bg-white p-5">
                        <span class="mt-0.5 flex size-7 shrink-0 items-center justify-center rounded-full bg-[#fbf2d1] text-sm font-bold text-[#8c7118]" aria-hidden="true">✓</span>
                        <p class="text-sm font-semibold leading-6">{{ $highlight }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="mb-14 rounded-[2rem] bg-[#20231f] px-6 py-8 text-white sm:mb-20 sm:px-10 sm:py-10">
            <div class="grid gap-8 lg:grid-cols-[0.7fr_1.3fr]">
                <div>
                    <p class="mb-3 text-xs font-bold uppercase tracking-[0.18em] text-[#f3c83c]">Apúntate estos consejos</p>
                    <h2 class="text-3xl font-extrabold tracking-[-0.055em]">Disfruta a tu manera.</h2>
                </div>
                <ul class="grid gap-4 sm:grid-cols-2">
                    @foreach ($event['tips'] as $tip)
                        <li class="flex gap-3 text-sm leading-6 text-white/80">
                            <span class="font-bold text-[#f3c83c]" aria-hidden="true">↗</span>
                            <span>{{ $tip }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    </div>
@endsection
