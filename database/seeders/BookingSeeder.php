<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the first user as the admin who creates all bookings
        $adminUserId = DB::table('users')->first()->id;
        
        // Get room IDs for the bookings
        $rooms = DB::table('rooms')->pluck('id', 'name')->toArray();
        
        $bookings = [
            // Today's bookings
            [
                'room_id' => $rooms['Conference Room A'],
                'title' => 'Weekly Team Standup',
                'description' => 'Development team weekly standup meeting',
                'start_datetime' => Carbon::today()->addHours(9),
                'end_datetime' => Carbon::today()->addHours(10),
                'attendee_count' => 8,
                'organizer_name' => 'John Doe',
                'organizer_email' => 'john.doe@company.com',
                'status' => 'confirmed',
                'recurring_pattern' => json_encode([
                    'type' => 'weekly',
                    'day_of_week' => 1, // Monday
                    'end_date' => Carbon::today()->addMonths(3)->format('Y-m-d')
                ]),
                'cancellation_reason' => null,
                'created_by' => $adminUserId,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'room_id' => $rooms['Meeting Room B'],
                'title' => 'Client Presentation',
                'description' => 'Quarterly business review with ABC Corp',
                'start_datetime' => Carbon::today()->addHours(14),
                'end_datetime' => Carbon::today()->addHours(16),
                'attendee_count' => 5,
                'organizer_name' => 'Sarah Johnson',
                'organizer_email' => 'sarah.johnson@company.com',
                'status' => 'confirmed',
                'recurring_pattern' => null,
                'cancellation_reason' => null,
                'created_by' => $adminUserId,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            // Tomorrow's bookings
            [
                'room_id' => $rooms['Boardroom'],
                'title' => 'Board Meeting',
                'description' => 'Monthly board of directors meeting',
                'start_datetime' => Carbon::tomorrow()->addHours(10),
                'end_datetime' => Carbon::tomorrow()->addHours(12),
                'attendee_count' => 12,
                'organizer_name' => 'Michael Smith',
                'organizer_email' => 'michael.smith@company.com',
                'status' => 'confirmed',
                'recurring_pattern' => json_encode([
                    'type' => 'monthly',
                    'day_of_month' => Carbon::tomorrow()->day,
                    'end_date' => Carbon::today()->addYear()->format('Y-m-d')
                ]),
                'cancellation_reason' => null,
                'created_by' => $adminUserId,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'room_id' => $rooms['Innovation Lab'],
                'title' => 'Design Thinking Workshop',
                'description' => 'Product design brainstorming session',
                'start_datetime' => Carbon::tomorrow()->addHours(13),
                'end_datetime' => Carbon::tomorrow()->addHours(17),
                'attendee_count' => 6,
                'organizer_name' => 'Emily Chen',
                'organizer_email' => 'emily.chen@company.com',
                'status' => 'confirmed',
                'recurring_pattern' => null,
                'cancellation_reason' => null,
                'created_by' => $adminUserId,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            // Next week bookings
            [
                'room_id' => $rooms['Training Room'],
                'title' => 'New Employee Orientation',
                'description' => 'Onboarding session for new hires',
                'start_datetime' => Carbon::today()->addWeek()->addHours(9),
                'end_datetime' => Carbon::today()->addWeek()->addHours(17),
                'attendee_count' => 15,
                'organizer_name' => 'HR Department',
                'organizer_email' => 'hr@company.com',
                'status' => 'confirmed',
                'recurring_pattern' => null,
                'cancellation_reason' => null,
                'created_by' => $adminUserId,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            // Cancelled booking example
            [
                'room_id' => $rooms['Conference Room A'],
                'title' => 'Project Review Meeting',
                'description' => 'Quarterly project status review',
                'start_datetime' => Carbon::today()->addDays(3)->addHours(15),
                'end_datetime' => Carbon::today()->addDays(3)->addHours(16),
                'attendee_count' => 10,
                'organizer_name' => 'David Wilson',
                'organizer_email' => 'david.wilson@company.com',
                'status' => 'cancelled',
                'recurring_pattern' => null,
                'cancellation_reason' => 'Key stakeholder unavailable, rescheduling required',
                'created_by' => $adminUserId,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('bookings')->insert($bookings);
    }
}
