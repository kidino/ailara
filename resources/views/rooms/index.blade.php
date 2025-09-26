<x-layouts.app title="Meeting Rooms">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl">
        <!-- Page Header -->
        <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-6">
            <flux:heading size="xl" class="mb-2">Meeting Rooms</flux:heading>
            <flux:text size="sm" variant="muted">
                Manage your meeting rooms, configure capacity, and equipment details.
            </flux:text>
        </div>

        <!-- Quick Stats -->
        @php
            $totalRooms = $rooms->count();
            $activeRooms = $rooms->where('is_active', true)->count();
            $currentTime = now();
            $availableRooms = $rooms->where('is_active', true)->filter(function($room) use ($currentTime) {
                return $room->isCurrentlyAvailable();
            })->count();
            $occupiedRooms = $activeRooms - $availableRooms;
            $utilizationRate = $activeRooms > 0 ? round(($occupiedRooms / $activeRooms) * 100) : 0;
        @endphp

        <div class="grid gap-4 md:grid-cols-4">
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <flux:heading size="sm" class="text-lg font-semibold">{{ $totalRooms }}</flux:heading>
                        <flux:text size="xs" variant="muted">Total Rooms</flux:text>
                    </div>
                    <flux:icon name="building-office" class="w-6 h-6 text-blue-500" />
                </div>
            </div>
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <flux:heading size="sm" class="text-lg font-semibold">{{ $availableRooms }}</flux:heading>
                        <flux:text size="xs" variant="muted">Available Now</flux:text>
                    </div>
                    <flux:icon name="check-circle" class="w-6 h-6 text-green-500" />
                </div>
            </div>
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <flux:heading size="sm" class="text-lg font-semibold">{{ $occupiedRooms }}</flux:heading>
                        <flux:text size="xs" variant="muted">Currently Occupied</flux:text>
                    </div>
                    <flux:icon name="users" class="w-6 h-6 text-orange-500" />
                </div>
            </div>
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <flux:heading size="sm" class="text-lg font-semibold">{{ $utilizationRate }}%</flux:heading>
                        <flux:text size="xs" variant="muted">Utilization Rate</flux:text>
                    </div>
                    <flux:icon name="chart-bar" class="w-6 h-6 text-purple-500" />
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-6">
            <div class="flex justify-between items-center mb-6">
                <flux:heading size="lg">Room Management</flux:heading>
                <flux:button variant="primary" href="{{ route('rooms.create') }}">
                    <flux:icon name="plus" class="w-4 h-4" />
                    Add New Room
                </flux:button>
            </div>

            @if(session('success'))
                <flux:callout variant="success" class="mb-6">
                    {{ session('success') }}
                </flux:callout>
            @endif

            @if(session('error'))
                <flux:callout variant="danger" class="mb-6">
                    {{ session('error') }}
                </flux:callout>
            @endif

            @if($rooms->count() > 0)
                <!-- Search and Filter Controls -->
                <div class="mb-6 space-y-4">
                    <div class="flex flex-col md:flex-row gap-4">
                        <!-- Search Input -->
                        <div class="flex-1">
                            <flux:input 
                                type="text" 
                                placeholder="Search rooms by name or location..." 
                                id="roomSearch"
                                class="w-full"
                            />
                        </div>

                        <!-- Status Filter -->
                        <div class="md:w-48">
                            <flux:select id="statusFilter" class="w-full">
                                <option value="">All Statuses</option>
                                <option value="active">Active Only</option>
                                <option value="inactive">Inactive Only</option>
                            </flux:select>
                        </div>

                        <!-- Capacity Filter -->
                        <div class="md:w-48">
                            <flux:select id="capacityFilter" class="w-full">
                                <option value="">All Capacities</option>
                                <option value="small">Small (1-8 people)</option>
                                <option value="medium">Medium (9-16 people)</option>
                                <option value="large">Large (17+ people)</option>
                            </flux:select>
                        </div>

                        <!-- Clear Filters -->
                        <div>
                            <flux:button variant="ghost" size="sm" id="clearFilters">
                                <flux:icon name="x-mark" class="w-4 h-4" />
                                Clear
                            </flux:button>
                        </div>
                    </div>

                    <!-- Results Count -->
                    <div class="text-sm text-neutral-600 dark:text-neutral-400">
                        <span id="resultsCount">{{ $rooms->count() }}</span> room(s) found
                    </div>
                </div>
                <!-- Rooms Grid -->
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach($rooms as $room)
                        <div 
                            class="room-card border border-neutral-200 dark:border-neutral-700 rounded-xl p-6 hover:shadow-lg transition-shadow"
                            data-name="{{ $room->name }}"
                            data-location="{{ $room->location }}"
                            data-status="{{ $room->is_active ? '1' : '0' }}"
                            data-capacity="{{ $room->capacity }}"
                        >
                            <!-- Room Header -->
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex-1">
                                    <flux:heading size="md" class="mb-1">{{ $room->name }}</flux:heading>
                                    <flux:text size="sm" variant="muted" class="flex items-center gap-1">
                                        <flux:icon name="map-pin" class="w-4 h-4" />
                                        {{ $room->location }}
                                    </flux:text>
                                </div>
                                <div class="flex items-center gap-2">
                                    @if($room->is_active)
                                        @if($room->isCurrentlyAvailable())
                                            <flux:badge variant="success" size="sm">Available</flux:badge>
                                        @else
                                            <flux:badge variant="warning" size="sm">Occupied</flux:badge>
                                        @endif
                                    @else
                                        <flux:badge variant="danger" size="sm">Inactive</flux:badge>
                                    @endif
                                </div>
                            </div>

                            <!-- Room Details -->
                            <div class="space-y-3 mb-4">
                                <div class="flex items-center gap-2">
                                    <flux:icon name="users" class="w-4 h-4 text-neutral-500" />
                                    <flux:text size="sm">Capacity: {{ $room->capacity }} people</flux:text>
                                </div>

                                @if($room->description)
                                    <flux:text size="sm" variant="muted" class="line-clamp-2">
                                        {{ $room->description }}
                                    </flux:text>
                                @endif

                                @if($room->equipment && count($room->equipment) > 0)
                                    <div>
                                        <flux:text size="xs" variant="muted" class="mb-1">Equipment:</flux:text>
                                        <div class="flex flex-wrap gap-1">
                                            @foreach($room->equipment as $equipment)
                                                <flux:badge variant="outline" size="xs">{{ $equipment }}</flux:badge>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                @if($room->bookings->count() > 0)
                                    <div>
                                        <flux:text size="xs" variant="muted" class="mb-1">Upcoming bookings:</flux:text>
                                        <flux:text size="xs" class="text-blue-600 dark:text-blue-400">
                                            {{ $room->bookings->count() }} booking(s)
                                        </flux:text>
                                    </div>
                                @endif
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex items-center gap-2">
                                <flux:button variant="outline" size="sm" href="{{ route('rooms.show', $room) }}" class="flex-1">
                                    <flux:icon name="eye" class="w-4 h-4" />
                                    View
                                </flux:button>
                                <flux:button variant="outline" size="sm" href="{{ route('rooms.edit', $room) }}">
                                    <flux:icon name="pencil" class="w-4 h-4" />
                                    Edit
                                </flux:button>
                                
                                <!-- Status Toggle -->
                                <form method="POST" action="{{ route('rooms.toggle-status', $room) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <flux:button 
                                        type="submit" 
                                        variant="outline" 
                                        size="sm"
                                        class="{{ $room->is_active ? 'text-red-600 hover:text-red-700' : 'text-green-600 hover:text-green-700' }}"
                                        onclick="return confirm('Are you sure you want to {{ $room->is_active ? 'deactivate' : 'activate' }} this room?')"
                                    >
                                        <flux:icon name="{{ $room->is_active ? 'x-mark' : 'check' }}" class="w-4 h-4" />
                                    </flux:button>
                                </form>

                                <!-- Delete Button -->
                                <form method="POST" action="{{ route('rooms.destroy', $room) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <flux:button 
                                        type="submit" 
                                        variant="outline" 
                                        size="sm"
                                        class="text-red-600 hover:text-red-700"
                                        onclick="return confirm('Are you sure you want to delete this room? This action cannot be undone.')"
                                    >
                                        <flux:icon name="trash" class="w-4 h-4" />
                                    </flux:button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <!-- Empty State -->
                <div class="flex items-center justify-center py-12">
                    <div class="text-center">
                        <flux:icon name="building-office-2" class="w-16 h-16 text-gray-400 mx-auto mb-4" />
                        <flux:heading size="lg" class="mb-2 text-gray-900 dark:text-gray-100">No rooms configured yet</flux:heading>
                        <flux:text size="sm" variant="muted" class="mb-4">
                            Get started by adding your first meeting room to the system.
                        </flux:text>
                        <flux:button variant="primary" href="{{ route('rooms.create') }}">
                            <flux:icon name="plus" class="w-4 h-4" />
                            Add Your First Room
                        </flux:button>
                    </div>
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('roomSearch');
            const statusFilter = document.getElementById('statusFilter');
            const capacityFilter = document.getElementById('capacityFilter');
            const clearFiltersBtn = document.getElementById('clearFilters');
            const resultsCount = document.getElementById('resultsCount');
            const roomCards = document.querySelectorAll('.room-card');

            function filterRooms() {
                const searchTerm = searchInput.value.toLowerCase();
                const statusValue = statusFilter.value;
                const capacityValue = capacityFilter.value;
                let visibleCount = 0;

                roomCards.forEach(card => {
                    const roomName = card.dataset.name.toLowerCase();
                    const roomLocation = card.dataset.location.toLowerCase();
                    const roomStatus = card.dataset.status;
                    const roomCapacity = parseInt(card.dataset.capacity);

                    let showCard = true;

                    // Search filter
                    if (searchTerm && !roomName.includes(searchTerm) && !roomLocation.includes(searchTerm)) {
                        showCard = false;
                    }

                    // Status filter
                    if (statusValue === 'active' && roomStatus !== '1') {
                        showCard = false;
                    } else if (statusValue === 'inactive' && roomStatus === '1') {
                        showCard = false;
                    }

                    // Capacity filter
                    if (capacityValue === 'small' && roomCapacity > 8) {
                        showCard = false;
                    } else if (capacityValue === 'medium' && (roomCapacity < 9 || roomCapacity > 16)) {
                        showCard = false;
                    } else if (capacityValue === 'large' && roomCapacity < 17) {
                        showCard = false;
                    }

                    if (showCard) {
                        card.style.display = 'block';
                        visibleCount++;
                    } else {
                        card.style.display = 'none';
                    }
                });

                resultsCount.textContent = visibleCount;
            }

            function clearFilters() {
                searchInput.value = '';
                statusFilter.value = '';
                capacityFilter.value = '';
                filterRooms();
            }

            // Event listeners
            searchInput.addEventListener('input', filterRooms);
            statusFilter.addEventListener('change', filterRooms);
            capacityFilter.addEventListener('change', filterRooms);
            clearFiltersBtn.addEventListener('click', clearFilters);
        });
    </script>
    @endpush
</x-layouts.app>