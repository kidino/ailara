<x-layouts.app title="Room Details - {{ $room->name }}">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl">
        <!-- Page Header -->
        <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <flux:button variant="ghost" href="{{ route('rooms.index') }}" class="shrink-0">
                        <flux:icon name="arrow-left" class="w-4 h-4" />
                    </flux:button>
                    <div>
                        <div class="flex items-center gap-3 mb-2">
                            <flux:heading size="xl">{{ $room->name }}</flux:heading>
                            @if($room->is_active)
                                @if($room->isCurrentlyAvailable())
                                    <flux:badge variant="success">Available Now</flux:badge>
                                @else
                                    <flux:badge variant="warning">Occupied</flux:badge>
                                @endif
                            @else
                                <flux:badge variant="danger">Inactive</flux:badge>
                            @endif
                        </div>
                        <flux:text size="sm" variant="muted" class="flex items-center gap-1">
                            <flux:icon name="map-pin" class="w-4 h-4" />
                            {{ $room->location }}
                        </flux:text>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <flux:button variant="outline" href="{{ route('rooms.edit', $room) }}">
                        <flux:icon name="pencil" class="w-4 h-4" />
                        Edit Room
                    </flux:button>
                    
                    <!-- Status Toggle -->
                    <form method="POST" action="{{ route('rooms.toggle-status', $room) }}" class="inline">
                        @csrf
                        @method('PATCH')
                        <flux:button 
                            type="submit" 
                            variant="outline"
                            class="{{ $room->is_active ? 'text-red-600 hover:text-red-700' : 'text-green-600 hover:text-green-700' }}"
                            onclick="return confirm('Are you sure you want to {{ $room->is_active ? 'deactivate' : 'activate' }} this room?')"
                        >
                            <flux:icon name="{{ $room->is_active ? 'x-mark' : 'check' }}" class="w-4 h-4" />
                            {{ $room->is_active ? 'Deactivate' : 'Activate' }}
                        </flux:button>
                    </form>
                </div>
            </div>
        </div>

        @if(session('success'))
            <flux:callout variant="success">
                {{ session('success') }}
            </flux:callout>
        @endif

        @if(session('error'))
            <flux:callout variant="danger">
                {{ session('error') }}
            </flux:callout>
        @endif

        <div class="grid gap-6 lg:grid-cols-3">
            <!-- Room Information -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Basic Information -->
                <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-6">
                    <flux:heading size="lg" class="mb-4">Room Information</flux:heading>
                    
                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <flux:text size="sm" variant="muted" class="mb-1">Capacity</flux:text>
                            <div class="flex items-center gap-2">
                                <flux:icon name="users" class="w-4 h-4 text-neutral-500" />
                                <flux:text size="sm">{{ $room->capacity }} people</flux:text>
                            </div>
                        </div>

                        <div>
                            <flux:text size="sm" variant="muted" class="mb-1">Status</flux:text>
                            <flux:text size="sm">
                                {{ $room->is_active ? 'Active' : 'Inactive' }}
                            </flux:text>
                        </div>

                        <div>
                            <flux:text size="sm" variant="muted" class="mb-1">Created</flux:text>
                            <flux:text size="sm">{{ $room->created_at->format('M j, Y g:i A') }}</flux:text>
                        </div>

                        <div>
                            <flux:text size="sm" variant="muted" class="mb-1">Last Updated</flux:text>
                            <flux:text size="sm">{{ $room->updated_at->format('M j, Y g:i A') }}</flux:text>
                        </div>
                    </div>

                    @if($room->description)
                        <div class="mt-6">
                            <flux:text size="sm" variant="muted" class="mb-2">Description</flux:text>
                            <flux:text size="sm" class="leading-relaxed">{{ $room->description }}</flux:text>
                        </div>
                    @endif
                </div>

                <!-- Equipment & Amenities -->
                @if($room->equipment && is_array($room->equipment) && count($room->equipment) > 0)
                    <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-6">
                        <flux:heading size="lg" class="mb-4">Equipment & Amenities</flux:heading>
                        
                        <div class="grid gap-3 md:grid-cols-2">
                            @foreach($room->equipment as $equipment)
                                <div class="flex items-center gap-3 p-3 bg-neutral-50 dark:bg-neutral-800 rounded-lg">
                                    <flux:icon name="check-circle" class="w-4 h-4 text-green-500 shrink-0" />
                                    <flux:text size="sm">{{ ucwords(str_replace('_', ' ', $equipment)) }}</flux:text>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Availability Hours -->
                @if($room->availability_hours && is_array($room->availability_hours) && isset($room->availability_hours['start']) && isset($room->availability_hours['end']))
                    <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-6">
                        <flux:heading size="lg" class="mb-4">Availability Hours</flux:heading>
                        
                        <div class="p-3 bg-neutral-50 dark:bg-neutral-800 rounded-lg">
                            <div class="flex items-center justify-between">
                                <flux:text size="sm" class="font-medium">
                                    @if(isset($room->availability_hours['days']) && is_array($room->availability_hours['days']))
                                        {{ implode(', ', array_map('ucfirst', $room->availability_hours['days'])) }}
                                    @else
                                        All Days
                                    @endif
                                </flux:text>
                                <flux:text size="sm" variant="muted">
                                    {{ \Carbon\Carbon::createFromFormat('H:i', $room->availability_hours['start'])->format('g:i A') }} - 
                                    {{ \Carbon\Carbon::createFromFormat('H:i', $room->availability_hours['end'])->format('g:i A') }}
                                </flux:text>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Recent Bookings -->
                @if($room->bookings->count() > 0)
                    <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-6">
                        <div class="flex items-center justify-between mb-4">
                            <flux:heading size="lg">Upcoming Bookings</flux:heading>
                            <flux:text size="sm" variant="muted">{{ $room->bookings->count() }} booking(s)</flux:text>
                        </div>
                        
                        <div class="space-y-3">
                            @foreach($room->bookings->take(5) as $booking)
                                <div class="flex items-center justify-between p-4 border border-neutral-200 dark:border-neutral-700 rounded-lg">
                                    <div class="flex-1">
                                        <flux:text size="sm" class="font-medium mb-1">{{ $booking->title }}</flux:text>
                                        <flux:text size="xs" variant="muted" class="flex items-center gap-1">
                                            <flux:icon name="calendar" class="w-3 h-3" />
                                            {{ $booking->start_datetime->format('M j, Y') }}
                                        </flux:text>
                                    </div>
                                    <div class="text-right">
                                        <flux:text size="xs" variant="muted" class="flex items-center gap-1 justify-end">
                                            <flux:icon name="clock" class="w-3 h-3" />
                                            {{ $booking->start_datetime->format('g:i A') }} - {{ $booking->end_datetime->format('g:i A') }}
                                        </flux:text>
                                        @if($booking->user)
                                            <flux:text size="xs" variant="muted" class="mt-1">
                                                by {{ $booking->user->name }}
                                            </flux:text>
                                        @endif
                                    </div>
                                </div>
                            @endforeach

                            @if($room->bookings->count() > 5)
                                <div class="text-center pt-2">
                                    <flux:button variant="ghost" size="sm">
                                        View All Bookings
                                    </flux:button>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Quick Stats -->
                <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-6">
                    <flux:heading size="lg" class="mb-4">Quick Stats</flux:heading>
                    
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <flux:text size="sm" variant="muted">Total Bookings</flux:text>
                            <flux:text size="sm" class="font-medium">
                                {{ $room->bookings()->count() }}
                            </flux:text>
                        </div>

                        <div class="flex items-center justify-between">
                            <flux:text size="sm" variant="muted">This Month</flux:text>
                            <flux:text size="sm" class="font-medium">
                                {{ $room->bookings()->whereMonth('start_datetime', now()->month)->count() }}
                            </flux:text>
                        </div>

                        <div class="flex items-center justify-between">
                            <flux:text size="sm" variant="muted">Upcoming</flux:text>
                            <flux:text size="sm" class="font-medium">
                                {{ $room->bookings()->where('start_datetime', '>=', now())->count() }}
                            </flux:text>
                        </div>

                        @php
                            $recentBookings = $room->bookings()->where('start_datetime', '>=', now()->subDays(30))->count();
                            $utilization = $recentBookings > 0 ? min(100, ($recentBookings / 20) * 100) : 0; // Rough calculation
                        @endphp

                        <div class="flex items-center justify-between">
                            <flux:text size="sm" variant="muted">Utilization</flux:text>
                            <flux:text size="sm" class="font-medium">{{ round($utilization) }}%</flux:text>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-6">
                    <flux:heading size="lg" class="mb-4">Quick Actions</flux:heading>
                    
                    <div class="space-y-3">
                        <flux:button variant="primary" class="w-full" disabled>
                            <flux:icon name="plus" class="w-4 h-4" />
                            Book This Room
                        </flux:button>

                        <flux:button variant="outline" class="w-full" disabled>
                            <flux:icon name="calendar" class="w-4 h-4" />
                            View Calendar
                        </flux:button>

                        <flux:button variant="outline" class="w-full" href="{{ route('rooms.edit', $room) }}">
                            <flux:icon name="cog-6-tooth" class="w-4 h-4" />
                            Room Settings
                        </flux:button>

                        <flux:text size="xs" variant="muted" class="text-center block mt-2">
                            Booking features available in Phase 3
                        </flux:text>
                    </div>
                </div>

                <!-- Room Management -->
                <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-6">
                    <flux:heading size="lg" class="mb-4">Room Management</flux:heading>
                    
                    <div class="space-y-3">
                        <flux:button variant="outline" class="w-full" href="{{ route('rooms.edit', $room) }}">
                            <flux:icon name="pencil" class="w-4 h-4" />
                            Edit Room
                        </flux:button>

                        <!-- Status Toggle -->
                        <form method="POST" action="{{ route('rooms.toggle-status', $room) }}" class="block">
                            @csrf
                            @method('PATCH')
                            <flux:button 
                                type="submit" 
                                variant="outline" 
                                class="w-full {{ $room->is_active ? 'text-red-600 hover:text-red-700' : 'text-green-600 hover:text-green-700' }}"
                                onclick="return confirm('Are you sure you want to {{ $room->is_active ? 'deactivate' : 'activate' }} this room?')"
                            >
                                <flux:icon name="{{ $room->is_active ? 'x-mark' : 'check' }}" class="w-4 h-4" />
                                {{ $room->is_active ? 'Deactivate Room' : 'Activate Room' }}
                            </flux:button>
                        </form>

                        <flux:separator />

                        <!-- Delete Room -->
                        <form method="POST" action="{{ route('rooms.destroy', $room) }}" class="block">
                            @csrf
                            @method('DELETE')
                            <flux:button 
                                type="submit" 
                                variant="outline" 
                                class="w-full text-red-600 hover:text-red-700"
                                onclick="return confirm('Are you sure you want to delete this room? This action cannot be undone.')"
                            >
                                <flux:icon name="trash" class="w-4 h-4" />
                                Delete Room
                            </flux:button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>