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
        // Every seeded user's password is "password" (see UserFactory).
        User::factory()->create([
            'name' => 'Ada Admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        $organizer = User::factory()->create([
            'name' => 'Olivia Organizer',
            'email' => 'organizer@example.com',
            'role' => 'organizer',
        ]);

        // A second organizer, to check that organizers edit only their own events.
        $otherOrganizer = User::factory()->create([
            'name' => 'Omar Organizer',
            'email' => 'organizer2@example.com',
            'role' => 'organizer',
        ]);

        $clubs = collect([
            Club::create(['name' => 'Robotics Club', 'description' => 'Build and program robots.']),
            Club::create(['name' => 'Music Club', 'description' => 'Jam sessions, concerts and open mics.']),
            Club::create(['name' => 'Debate Society', 'description' => 'Weekly debates on current topics.']),
        ]);

        // 15 events by Olivia (1 to 15) and 5 by Omar (16 to 20).
        $events = Event::factory()->count(15)->create([
            'user_id' => $organizer->id,
            'club_id' => fn () => $clubs->random()->id,
        ])->merge(Event::factory()->count(5)->create([
            'user_id' => $otherOrganizer->id,
            'club_id' => fn () => $clubs->random()->id,
        ]));

        // A student to log in as. Registered for 2 events, so "My Events" isn't empty.
        $student = User::factory()->create([
            'name' => 'Sam Student',
            'email' => 'student@example.com',
        ]);
        $student->registeredEvents()->attach($events->random(2));

        // 8 more students, each registered for 3 random events.
        User::factory()->count(8)->create()->each(function (User $user) use ($events) {
            $user->registeredEvents()->attach($events->random(3));
        });
    }
}
