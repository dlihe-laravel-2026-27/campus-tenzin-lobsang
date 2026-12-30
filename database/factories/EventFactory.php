<?php

namespace Database\Factories;

use App\Models\Club;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'club_id' => Club::factory(),
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'venue' => fake()->randomElement([
                'College Auditorium',
                'Computer Lab',
                'Main Hall',
                'Seminar Room',
                'College Ground',
            ]),
            'event_date' => fake()->dateTimeBetween('+1 week', '+3 months')->format('Y-m-d'),
            'event_time' => fake()->randomElement(['09:00:00', '10:30:00', '14:00:00', '16:00:00']),
            'capacity' => fake()->numberBetween(20, 200),
        ];
    }
}
