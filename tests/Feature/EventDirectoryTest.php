<?php

test('the agenda shows upcoming events and information about the sample dates', function () {
    $this->get('/')
        ->assertOk()
        ->assertViewIs('welcome')
        ->assertSee('Hay un plan')
        ->assertSee('Selección de eventos 2027')
        ->assertSee('San Fermín');
});

test('the agenda orders events by date and credits event-specific photos', function () {
    $this->get('/')
        ->assertOk()
        ->assertViewHas('events', function ($events): bool {
            return $events->pluck('slug')->take(3)->all() === [
                'tamborrada-san-sebastian',
                'carnaval-de-cadiz',
                'las-fallas',
            ];
        })
        ->assertSee('Foto: SanSe · dominio público');
});

test('the agenda filters by category, month, and destination', function () {
    $this->get(route('events.index', [
        'category' => 'Música',
        'month' => 6,
        'q' => 'Barcelona',
    ]))
        ->assertOk()
        ->assertSee('Sónar Barcelona')
        ->assertDontSee('San Fermín')
        ->assertDontSee('Las Fallas');
});

test('an event page shows advice and a link to official ticket information', function () {
    $this->get('/eventos/sonar-barcelona')
        ->assertOk()
        ->assertViewIs('events.show')
        ->assertSee('Sónar Barcelona')
        ->assertSee('Compra únicamente desde la web oficial')
        ->assertSee('https://sonar.es/es/tickets', false);
});

test('an event page explains provisional dates and links its photo credit', function () {
    $this->get('/eventos/la-tomatina')
        ->assertOk()
        ->assertSee('25 agosto 2027')
        ->assertSee('pendiente de anuncio')
        ->assertSee('https://commons.wikimedia.org/wiki/File:Tomatina_2006.jpg', false);
});

test('an unknown event returns a not found response', function () {
    $this->get('/eventos/no-existe')->assertNotFound();
});
