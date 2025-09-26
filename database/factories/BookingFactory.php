<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $start = $this->faker->dateTimeBetween('now', '+30 days');
        $duration = $this->faker->randomElement([30, 60, 90, 120, 180]); // minutes
        $end = clone $start;
        $end->modify("+{$duration} minutes");

        $meetingTypes = [
            'Team Standup', 'Client Meeting', 'Board Meeting', 'Training Session',
            'Project Review', 'Design Workshop', 'Strategy Planning', 'All Hands',
            'Interview', 'Presentation', 'Brainstorming Session', 'Product Demo'
        ];

        return [
            'room_id' => \App\Models\Room::factory(),
            'title' => $this->faker->randomElement($meetingTypes),
            'description' => $this->faker->sentence(6),
            'start_datetime' => $start,
            'end_datetime' => $end,
            'attendee_count' => $this->faker->numberBetween(2, 15),
            'organizer_name' => $this->faker->name(),
            'organizer_email' => $this->faker->safeEmail(),
            'status' => $this->faker->randomElement(['confirmed', 'confirmed', 'confirmed', 'cancelled', 'completed']), // More confirmed
            'recurring_pattern' => $this->faker->optional(0.2)->randomElement([
                [
                    'type' => 'weekly',
                    'day_of_week' => $this->faker->numberBetween(1, 5),
                    'end_date' => $this->faker->dateTimeBetween('+1 month', '+6 months')->format('Y-m-d')
                ],
                [
                    'type' => 'monthly',
                    'day_of_month' => $this->faker->numberBetween(1, 28),
                    'end_date' => $this->faker->dateTimeBetween('+3 months', '+12 months')->format('Y-m-d')
                ]
            ]),
            'cancellation_reason' => $this->faker->optional(0.1)->sentence(4),
            'created_by' => \App\Models\User::factory(),
        ];
    }

    /**
     * Indicate that the booking is confirmed.
     */
    public function confirmed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'confirmed',
            'cancellation_reason' => null,
        ]);
    }

    /**
     * Indicate that the booking is cancelled.
     */
    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'cancelled',
            'cancellation_reason' => $this->faker->sentence(4),
        ]);
    }

    /**
     * Indicate that the booking is completed.
     */
    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'completed',
            'cancellation_reason' => null,
            'start_datetime' => $this->faker->dateTimeBetween('-30 days', '-1 day'),
            'end_datetime' => function (array $attributes) {
                $start = new \DateTime($attributes['start_datetime']);
                $duration = $this->faker->randomElement([30, 60, 90, 120, 180]);
                return $start->modify("+{$duration} minutes");
            },
        ]);
    }

    /**
     * Indicate that the booking is recurring.
     */
    public function recurring(): static
    {
        return $this->state(fn (array $attributes) => [
            'recurring_pattern' => [
                'type' => $this->faker->randomElement(['weekly', 'monthly']),
                'day_of_week' => $this->faker->numberBetween(1, 5),
                'end_date' => $this->faker->dateTimeBetween('+1 month', '+6 months')->format('Y-m-d')
            ],
        ]);
    }
}
