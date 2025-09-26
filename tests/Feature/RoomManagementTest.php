<?php

declare(strict_types=1);

use App\Models\{Room, User};
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::factory()->create(['is_admin' => true]);
    $this->user = User::factory()->create(['is_admin' => false]);
});

describe('Room Index Page', function () {
    test('admin can view rooms index page', function () {
        $response = $this->actingAs($this->admin)->get(route('rooms.index'));
        
        $response->assertSuccessful()
                 ->assertViewIs('rooms.index')
                 ->assertSee('Meeting Rooms')
                 ->assertSee('Add New Room');
    });

    test('non-admin user can view rooms index page', function () {
        $response = $this->actingAs($this->user)->get(route('rooms.index'));
        
        $response->assertSuccessful()
                 ->assertViewIs('rooms.index');
    });

    test('guest cannot access rooms index page', function () {
        $response = $this->get(route('rooms.index'));
        
        $response->assertRedirect(route('login'));
    });

    test('displays rooms with correct information', function () {
        $room = Room::factory()->create([
            'name' => 'Test Conference Room',
            'location' => 'First Floor',
            'capacity' => 12,
            'is_active' => true
        ]);

        $response = $this->actingAs($this->admin)->get(route('rooms.index'));
        
        $response->assertSee($room->name)
                 ->assertSee($room->location)
                 ->assertSee($room->capacity . ' people');
    });
});

describe('Room Creation', function () {
    test('admin can view room creation form', function () {
        $response = $this->actingAs($this->admin)->get(route('rooms.create'));
        
        $response->assertSuccessful()
                 ->assertViewIs('rooms.create')
                 ->assertSee('Add New Room');
    });

    test('admin can create a new room', function () {
        $roomData = [
            'name' => 'New Conference Room',
            'description' => 'A spacious conference room',
            'capacity' => 15,
            'location' => 'Second Floor, East Wing',
            'equipment' => ['projector', 'whiteboard'],
            'availability_hours' => [
                ['day' => 'monday', 'start_time' => '09:00', 'end_time' => '17:00']
            ],
            'is_active' => true
        ];

        $response = $this->actingAs($this->admin)->post(route('rooms.store'), $roomData);
        
        $response->assertRedirect(route('rooms.index'))
                 ->assertSessionHas('success', 'Room created successfully.');

        $this->assertDatabaseHas('rooms', [
            'name' => 'New Conference Room',
            'capacity' => 15,
            'location' => 'Second Floor, East Wing',
            'is_active' => true
        ]);
    });

    test('non-admin cannot create rooms', function () {
        $roomData = [
            'name' => 'Unauthorized Room',
            'capacity' => 10,
            'location' => 'Test Location'
        ];

        $response = $this->actingAs($this->user)->post(route('rooms.store'), $roomData);
        
        $response->assertForbidden();
        
        $this->assertDatabaseMissing('rooms', [
            'name' => 'Unauthorized Room'
        ]);
    });

    test('room creation validates required fields', function () {
        $response = $this->actingAs($this->admin)->post(route('rooms.store'), []);
        
        $response->assertSessionHasErrors(['name', 'capacity', 'location']);
    });

    test('room creation validates unique name', function () {
        Room::factory()->create(['name' => 'Existing Room']);

        $response = $this->actingAs($this->admin)->post(route('rooms.store'), [
            'name' => 'Existing Room',
            'capacity' => 10,
            'location' => 'Test Location'
        ]);
        
        $response->assertSessionHasErrors(['name']);
    });

    test('room creation validates capacity range', function () {
        $response = $this->actingAs($this->admin)->post(route('rooms.store'), [
            'name' => 'Test Room',
            'capacity' => 0,
            'location' => 'Test Location'
        ]);
        
        $response->assertSessionHasErrors(['capacity']);

        $response = $this->actingAs($this->admin)->post(route('rooms.store'), [
            'name' => 'Test Room 2',
            'capacity' => 1001,
            'location' => 'Test Location'
        ]);
        
        $response->assertSessionHasErrors(['capacity']);
    });
});

describe('Room Show/Detail Page', function () {
    test('admin can view room details', function () {
        $room = Room::factory()->create([
            'name' => 'Detail Room',
            'description' => 'Room for testing details',
            'equipment' => ['projector', 'whiteboard']
        ]);

        $response = $this->actingAs($this->admin)->get(route('rooms.show', $room));
        
        $response->assertSuccessful()
                 ->assertViewIs('rooms.show')
                 ->assertSee($room->name)
                 ->assertSee($room->description)
                 ->assertSee('Projector');
    });

    test('user can view room details', function () {
        $room = Room::factory()->create();

        $response = $this->actingAs($this->user)->get(route('rooms.show', $room));
        
        $response->assertSuccessful();
    });
});

describe('Room Update', function () {
    test('admin can view room edit form', function () {
        $room = Room::factory()->create();

        $response = $this->actingAs($this->admin)->get(route('rooms.edit', $room));
        
        $response->assertSuccessful()
                 ->assertViewIs('rooms.edit')
                 ->assertSee('Edit Room');
    });

    test('admin can update room', function () {
        $room = Room::factory()->create(['name' => 'Original Name']);

        $updateData = [
            'name' => 'Updated Room Name',
            'description' => 'Updated description',
            'capacity' => 20,
            'location' => 'Updated Location',
            'equipment' => ['updated_equipment'],
            'is_active' => false
        ];

        $response = $this->actingAs($this->admin)->put(route('rooms.update', $room), $updateData);
        
        $response->assertRedirect(route('rooms.index'))
                 ->assertSessionHas('success', 'Room updated successfully.');

        $room->refresh();
        
        expect($room->name)->toBe('Updated Room Name');
        expect($room->description)->toBe('Updated description');
        expect($room->capacity)->toBe(20);
        expect($room->location)->toBe('Updated Location');
        expect($room->is_active)->toBeFalse();
    });

    test('non-admin cannot update rooms', function () {
        $room = Room::factory()->create(['name' => 'Original Name']);

        $response = $this->actingAs($this->user)->put(route('rooms.update', $room), [
            'name' => 'Unauthorized Update'
        ]);
        
        $response->assertForbidden();
        
        $room->refresh();
        expect($room->name)->toBe('Original Name');
    });

    test('room update validates unique name except for current room', function () {
        $room1 = Room::factory()->create(['name' => 'Room 1']);
        $room2 = Room::factory()->create(['name' => 'Room 2']);

        // Should fail - name already exists
        $response = $this->actingAs($this->admin)->put(route('rooms.update', $room1), [
            'name' => 'Room 2',
            'capacity' => $room1->capacity,
            'location' => $room1->location
        ]);
        
        $response->assertSessionHasErrors(['name']);

        // Should succeed - same name as current room
        $response = $this->actingAs($this->admin)->put(route('rooms.update', $room1), [
            'name' => 'Room 1',
            'capacity' => 25,
            'location' => $room1->location
        ]);
        
        $response->assertRedirect(route('rooms.index'))
                 ->assertSessionHasNoErrors();
    });
});

describe('Room Status Toggle', function () {
    test('admin can toggle room status', function () {
        $room = Room::factory()->create(['is_active' => true]);

        $response = $this->actingAs($this->admin)->patch(route('rooms.toggle-status', $room));
        
        $response->assertRedirect(route('rooms.index'))
                 ->assertSessionHas('success', 'Room deactivated successfully.');

        $room->refresh();
        expect($room->is_active)->toBeFalse();

        // Toggle back
        $response = $this->actingAs($this->admin)->patch(route('rooms.toggle-status', $room));
        
        $response->assertRedirect(route('rooms.index'))
                 ->assertSessionHas('success', 'Room activated successfully.');

        $room->refresh();
        expect($room->is_active)->toBeTrue();
    });
});

describe('Room Deletion', function () {
    test('admin can delete room without future bookings', function () {
        $room = Room::factory()->create();

        $response = $this->actingAs($this->admin)->delete(route('rooms.destroy', $room));
        
        $response->assertRedirect(route('rooms.index'))
                 ->assertSessionHas('success', 'Room deleted successfully.');

        $this->assertModelMissing($room);
    });

    test('admin cannot delete room with future bookings', function () {
        $room = Room::factory()->create();
        
        // Create a future booking
        $room->bookings()->create([
            'title' => 'Future Meeting',
            'booking_date' => now()->addDay()->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '11:00:00',
            'created_by' => $this->admin->id
        ]);

        $response = $this->actingAs($this->admin)->delete(route('rooms.destroy', $room));
        
        $response->assertRedirect(route('rooms.index'))
                 ->assertSessionHas('error', 'Cannot delete room with future bookings. Please cancel all future bookings first.');

        $this->assertModelExists($room);
    });

    test('non-admin cannot delete rooms', function () {
        $room = Room::factory()->create();

        $response = $this->actingAs($this->user)->delete(route('rooms.destroy', $room));
        
        $response->assertForbidden();
        $this->assertModelExists($room);
    });
});

describe('Room Authorization', function () {
    test('guest cannot access any room routes', function () {
        $room = Room::factory()->create();

        $routes = [
            ['GET', route('rooms.index')],
            ['GET', route('rooms.create')],
            ['GET', route('rooms.show', $room)],
            ['GET', route('rooms.edit', $room)],
        ];

        foreach ($routes as [$method, $route]) {
            $response = $this->call($method, $route);
            $response->assertRedirect(route('login'));
        }
    });
});
