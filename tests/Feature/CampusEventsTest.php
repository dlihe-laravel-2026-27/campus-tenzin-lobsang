<?php

use App\Models\Club;
use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('home, about, and contact pages render with navigation links', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee(route('contact'), false)
        ->assertSee(route('events.index'), false);

    $this->get(route('about'))
        ->assertOk()
        ->assertSee(route('contact'), false)
        ->assertSee(route('events.index'), false);

    $this->get(route('contact'))
        ->assertOk()
        ->assertSee('Contact Us')
        ->assertSee(route('home'), false);
});

test('events index displays events linked to their detail pages', function () {
    $club = Club::factory()->create(['name' => 'Robotics Club']);
    $event = Event::factory()->create([
        'club_id' => $club->id,
        'title' => 'Intro to Arduino',
    ]);

    $this->get(route('events.index'))
        ->assertOk()
        ->assertSee('Robotics Club')
        ->assertSee('Intro to Arduino')
        ->assertSee(route('events.show', $event), false);
});

test('event show page displays full event details', function () {
    $club = Club::factory()->create(['name' => 'Music Club']);
    $event = Event::factory()->create([
        'club_id' => $club->id,
        'title' => 'Acoustic Night',
        'venue' => 'Main Auditorium',
        'description' => 'An evening of live acoustic performances.',
        'starts_at' => '2027-01-15 18:00:00',
    ]);

    $this->get(route('events.show', $event))
        ->assertOk()
        ->assertSee('Acoustic Night')
        ->assertSee('Music Club')
        ->assertSee('Main Auditorium')
        ->assertSee('Fri 15 Jan 2027, 6:00 PM')
        ->assertSee('An evening of live acoustic performances.')
        ->assertSee(route('events.index'), false);
});

test('missing event returns 404', function () {
    $this->get('/events/9999')
        ->assertNotFound();
});
