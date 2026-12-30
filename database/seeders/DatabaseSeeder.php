<?php

namespace Database\Seeders;

use App\Models\Club;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $student = User::factory()->create([
            'name' => 'Sam Student',
            'email' => 'student@example.com',
        ]);

        $alice = User::factory()->create([
            'name' => 'Alice Attendee',
            'email' => 'alice@example.com',
        ]);

        $cultural = Club::create([
            'name' => 'Cultural Club',
            'description' => 'Music, dance and cultural celebrations.',
        ]);
        $technical = Club::create([
            'name' => 'Technical Club',
            'description' => 'Coding workshops, hackathons and tech talks.',
        ]);
        $sports = Club::create([
            'name' => 'Sports Club',
            'description' => 'Outdoor games, tournaments and fitness.',
        ]);

        $fest = Event::create([
            'club_id' => $cultural->id,
            'title' => 'Annual Cultural Fest',
            'description' => 'A celebration of music, dance and culture.',
            'venue' => 'College Auditorium',
            'event_date' => '2026-12-28',
            'event_time' => '10:00:00',
            'capacity' => 200,
        ]);

        $workshop = Event::create([
            'club_id' => $technical->id,
            'title' => 'Web Development Workshop',
            'description' => 'Learn HTML, CSS, JavaScript and Laravel.',
            'venue' => 'Computer Lab',
            'event_date' => '2026-12-29',
            'event_time' => '11:30:00',
            'capacity' => 50,
        ]);

        Event::create([
            'club_id' => $sports->id,
            'title' => 'Sports Day',
            'description' => 'Inter-college sports competitions.',
            'venue' => 'College Ground',
            'event_date' => '2027-01-05',
            'event_time' => '09:00:00',
            'capacity' => 300,
        ]);

        $fest->attendees()->attach($alice->id);
        $workshop->attendees()->attach([$student->id, $alice->id]);
    }
}
