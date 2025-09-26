<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rooms = [
            [
                'name' => 'Conference Room A',
                'description' => 'Large conference room with video conferencing capabilities',
                'capacity' => 12,
                'location' => 'Ground Floor, East Wing',
                'equipment' => json_encode([
                    'projector',
                    'whiteboard',
                    'video_conferencing',
                    'audio_system',
                    'laptop_hdmi',
                    'wifi'
                ]),
                'availability_hours' => json_encode([
                    'start' => '08:00',
                    'end' => '18:00',
                    'days' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday']
                ]),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Meeting Room B',
                'description' => 'Small meeting room perfect for team discussions',
                'capacity' => 6,
                'location' => 'First Floor, North Wing',
                'equipment' => json_encode([
                    'whiteboard',
                    'flip_chart',
                    'wifi',
                    'coffee_station'
                ]),
                'availability_hours' => json_encode([
                    'start' => '09:00',
                    'end' => '17:00',
                    'days' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday']
                ]),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Boardroom',
                'description' => 'Executive boardroom for important meetings',
                'capacity' => 16,
                'location' => 'Second Floor, Executive Suite',
                'equipment' => json_encode([
                    'large_display',
                    'video_conferencing',
                    'audio_system',
                    'wireless_presentation',
                    'executive_chairs',
                    'catering_setup',
                    'wifi'
                ]),
                'availability_hours' => json_encode([
                    'start' => '08:00',
                    'end' => '19:00',
                    'days' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday']
                ]),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Innovation Lab',
                'description' => 'Creative workspace for brainstorming and innovation sessions',
                'capacity' => 8,
                'location' => 'First Floor, Creative Zone',
                'equipment' => json_encode([
                    'smart_whiteboard',
                    'sticky_walls',
                    'moveable_furniture',
                    'standing_desks',
                    'wifi',
                    'design_supplies'
                ]),
                'availability_hours' => json_encode([
                    'start' => '08:00',
                    'end' => '20:00',
                    'days' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday']
                ]),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Training Room',
                'description' => 'Large training room with classroom setup',
                'capacity' => 24,
                'location' => 'Ground Floor, Training Center',
                'equipment' => json_encode([
                    'projector',
                    'microphone',
                    'audio_system',
                    'whiteboard',
                    'flip_charts',
                    'classroom_tables',
                    'wifi',
                    'power_outlets'
                ]),
                'availability_hours' => json_encode([
                    'start' => '08:00',
                    'end' => '18:00',
                    'days' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday']
                ]),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('rooms')->insert($rooms);
    }
}
