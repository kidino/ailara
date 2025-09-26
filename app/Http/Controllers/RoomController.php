<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Http\Requests\StoreRoomRequest;
use App\Http\Requests\UpdateRoomRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RoomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $rooms = Room::with(['bookings' => function ($query) {
            $query->where('start_datetime', '>=', now())
                  ->orderBy('start_datetime');
        }])
        ->orderBy('name')
        ->get();

        return view('rooms.index', compact('rooms'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('rooms.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRoomRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        
        // Handle JSON fields
        $validated['equipment'] = $validated['equipment'] ?? [];
        $validated['availability_hours'] = $validated['availability_hours'] ?? [];
        
        Room::create($validated);

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Room created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Room $room): View
    {
        $room->load(['bookings' => function ($query) {
            $query->where('start_datetime', '>=', now())
                  ->orderBy('start_datetime')
                  ->with('user');
        }]);

        return view('rooms.show', compact('room'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Room $room): View
    {
        return view('rooms.edit', compact('room'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRoomRequest $request, Room $room): RedirectResponse
    {
        $validated = $request->validated();
        
        // Handle JSON fields
        $validated['equipment'] = $validated['equipment'] ?? [];
        $validated['availability_hours'] = $validated['availability_hours'] ?? [];
        
        $room->update($validated);

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Room updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Room $room): RedirectResponse
    {
        // Check if room has any future bookings
        $futureBookings = $room->bookings()
            ->where('booking_date', '>=', now()->toDateString())
            ->exists();

        if ($futureBookings) {
            return redirect()
                ->route('rooms.index')
                ->with('error', 'Cannot delete room with future bookings. Please cancel all future bookings first.');
        }

        $room->delete();

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Room deleted successfully.');
    }

    /**
     * Toggle room active status.
     */
    public function toggleStatus(Room $room): RedirectResponse
    {
        $room->update(['is_active' => !$room->is_active]);

        $status = $room->is_active ? 'activated' : 'deactivated';
        
        return redirect()
            ->route('rooms.index')
            ->with('success', "Room {$status} successfully.");
    }
}
