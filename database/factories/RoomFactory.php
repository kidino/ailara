<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Room>
 */
class RoomFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $roomTypes = ['Conference Room', 'Meeting Room', 'Boardroom', 'Training Room', 'Innovation Lab', 'Break Room', 'Executive Suite'];
        $locations = ['Ground Floor', 'First Floor', 'Second Floor', 'Third Floor'];
        $wings = ['East Wing', 'West Wing', 'North Wing', 'South Wing', 'Central'];
        
        $equipmentOptions = [
            'projector', 'whiteboard', 'video_conferencing', 'audio_system', 
            'laptop_hdmi', 'wifi', 'flip_chart', 'coffee_station', 
            'large_display', 'wireless_presentation', 'executive_chairs',
            'catering_setup', 'smart_whiteboard', 'sticky_walls', 
            'moveable_furniture', 'standing_desks', 'microphone', 'power_outlets'
        ];

        return [
            'name' => $this->faker->randomElement($roomTypes) . ' ' . $this->faker->randomLetter() . $this->faker->numberBetween(1, 20),
            'description' => $this->faker->sentence(8),
            'capacity' => $this->faker->randomElement([4, 6, 8, 10, 12, 16, 20, 24, 30]),
            'location' => $this->faker->randomElement($locations) . ', ' . $this->faker->randomElement($wings),
            'equipment' => $this->faker->randomElements($equipmentOptions, $this->faker->numberBetween(3, 8)),
            'availability_hours' => [
                'start' => $this->faker->randomElement(['08:00', '09:00']),
                'end' => $this->faker->randomElement(['17:00', '18:00', '19:00']),
                'days' => $this->faker->randomElements(
                    ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'],
                    $this->faker->numberBetween(5, 6)
                )
            ],
            'is_active' => $this->faker->boolean(90), // 90% chance of being active
        ];
    }
}
