<x-layouts.app title="Edit Room">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl">
        <!-- Page Header -->
        <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-6">
            <div class="flex items-center gap-4">
                <flux:button variant="ghost" href="{{ route('rooms.index') }}" class="shrink-0">
                    <flux:icon name="arrow-left" class="w-4 h-4" />
                </flux:button>
                <div>
                    <flux:heading size="xl" class="mb-2">Edit Room: {{ $room->name }}</flux:heading>
                    <flux:text size="sm" variant="muted">
                        Update room information, capacity, location, and equipment details.
                    </flux:text>
                </div>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-6">
            <form method="POST" action="{{ route('rooms.update', $room) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Basic Information -->
                <div>
                    <flux:heading size="lg" class="mb-4">Basic Information</flux:heading>
                    
                    <div class="grid gap-6 md:grid-cols-2">
                        <!-- Room Name -->
                        <flux:field>
                            <flux:label>Room Name *</flux:label>
                            <flux:input 
                                name="name" 
                                value="{{ old('name', $room->name) }}" 
                                placeholder="e.g., Conference Room A"
                                required 
                            />
                            <flux:error name="name" />
                        </flux:field>

                        <!-- Location -->
                        <flux:field>
                            <flux:label>Location *</flux:label>
                            <flux:input 
                                name="location" 
                                value="{{ old('location', $room->location) }}" 
                                placeholder="e.g., 3rd Floor, West Wing"
                                required 
                            />
                            <flux:error name="location" />
                        </flux:field>
                    </div>

                    <div class="grid gap-6 md:grid-cols-2 mt-6">
                        <!-- Capacity -->
                        <flux:field>
                            <flux:label>Capacity *</flux:label>
                            <flux:input 
                                type="number" 
                                name="capacity" 
                                value="{{ old('capacity', $room->capacity) }}" 
                                placeholder="e.g., 12"
                                min="1"
                                max="1000"
                                required 
                            />
                            <flux:error name="capacity" />
                        </flux:field>

                        <!-- Status -->
                        <flux:field>
                            <flux:label>Status</flux:label>
                            <flux:switch 
                                name="is_active" 
                                value="1"
                                {{ old('is_active', $room->is_active) ? 'checked' : '' }}
                            />
                            <flux:text size="sm" variant="muted">Room is available for booking</flux:text>
                        </flux:field>
                    </div>

                    <!-- Description -->
                    <flux:field class="mt-6">
                        <flux:label>Description</flux:label>
                        <flux:textarea 
                            name="description" 
                            placeholder="Optional description of the room features, ambiance, or special notes..."
                            rows="3"
                        >{{ old('description', $room->description) }}</flux:textarea>
                        <flux:error name="description" />
                    </flux:field>
                </div>

                <flux:separator />

                <!-- Equipment -->
                <div>
                    <flux:heading size="lg" class="mb-4">Equipment & Amenities</flux:heading>
                    
                    <div id="equipment-container">
                        <flux:text size="sm" variant="muted" class="mb-4">
                            Update equipment and amenities available in this room. Click "Add Equipment" to add more items.
                        </flux:text>

                        @php
                            $equipmentItems = old('equipment', $room->equipment ?? ['']);
                            if (empty($equipmentItems)) $equipmentItems = [''];
                        @endphp

                        @foreach($equipmentItems as $index => $equipment)
                            <div class="equipment-item flex items-center gap-3 mb-3">
                                <flux:field class="flex-1">
                                    <flux:input 
                                        name="equipment[]" 
                                        value="{{ $equipment }}" 
                                        placeholder="e.g., Projector, Whiteboard, Video Conferencing"
                                    />
                                </flux:field>
                                <flux:button 
                                    type="button" 
                                    variant="ghost" 
                                    size="sm"
                                    class="remove-equipment text-red-600 hover:text-red-700"
                                    onclick="removeEquipment(this)"
                                >
                                    <flux:icon name="x-mark" class="w-4 h-4" />
                                </flux:button>
                            </div>
                        @endforeach

                        @if($errors->has('equipment.*'))
                            <flux:error name="equipment.*" />
                        @endif
                    </div>

                    <flux:button 
                        type="button" 
                        variant="outline" 
                        size="sm"
                        onclick="addEquipment()"
                        class="mt-2"
                    >
                        <flux:icon name="plus" class="w-4 h-4" />
                        Add Equipment
                    </flux:button>
                </div>

                <flux:separator />

                <!-- Availability Hours -->
                <div>
                    <flux:heading size="lg" class="mb-4">Availability Hours</flux:heading>
                    
                    <flux:text size="sm" variant="muted" class="mb-4">
                        Update the hours when this room is available for booking. Leave empty to use default business hours (9:00 AM - 6:00 PM).
                    </flux:text>

                    <div id="availability-container" class="space-y-4">
                        @php
                            $availabilityHours = old('availability_hours', $room->availability_hours ?? []);
                            $daysOfWeek = [
                                'monday' => 'Monday',
                                'tuesday' => 'Tuesday', 
                                'wednesday' => 'Wednesday',
                                'thursday' => 'Thursday',
                                'friday' => 'Friday',
                                'saturday' => 'Saturday',
                                'sunday' => 'Sunday'
                            ];
                        @endphp

                        @foreach($availabilityHours as $index => $hours)
                            <div class="availability-item border border-neutral-200 dark:border-neutral-700 rounded-lg p-4">
                                <div class="flex items-center gap-4">
                                    <flux:field>
                                        <flux:label>Day</flux:label>
                                        <flux:select name="availability_hours[{{ $index }}][day]">
                                            <option value="">Select day</option>
                                            @foreach($daysOfWeek as $value => $label)
                                                <option 
                                                    value="{{ $value }}" 
                                                    {{ ($hours['day'] ?? '') === $value ? 'selected' : '' }}
                                                >
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </flux:select>
                                    </flux:field>

                                    <flux:field>
                                        <flux:label>Start Time</flux:label>
                                        <flux:input 
                                            type="time" 
                                            name="availability_hours[{{ $index }}][start_time]" 
                                            value="{{ $hours['start_time'] ?? '' }}"
                                        />
                                    </flux:field>

                                    <flux:field>
                                        <flux:label>End Time</flux:label>
                                        <flux:input 
                                            type="time" 
                                            name="availability_hours[{{ $index }}][end_time]" 
                                            value="{{ $hours['end_time'] ?? '' }}"
                                        />
                                    </flux:field>

                                    <flux:button 
                                        type="button" 
                                        variant="ghost" 
                                        size="sm"
                                        class="remove-availability text-red-600 hover:text-red-700 mt-6"
                                        onclick="removeAvailability(this)"
                                    >
                                        <flux:icon name="x-mark" class="w-4 h-4" />
                                    </flux:button>
                                </div>
                            </div>
                        @endforeach

                        @if($errors->has('availability_hours.*.*'))
                            <div class="text-sm text-red-600">
                                Please check the availability hours for errors.
                            </div>
                        @endif
                    </div>

                    <flux:button 
                        type="button" 
                        variant="outline" 
                        size="sm"
                        onclick="addAvailability()"
                        class="mt-4"
                    >
                        <flux:icon name="plus" class="w-4 h-4" />
                        Add Availability Hours
                    </flux:button>
                </div>

                <flux:separator />

                <!-- Form Actions -->
                <div class="flex items-center justify-end gap-3">
                    <flux:button variant="ghost" href="{{ route('rooms.index') }}">
                        Cancel
                    </flux:button>
                    <flux:button type="submit" variant="primary">
                        <flux:icon name="check" class="w-4 h-4" />
                        Update Room
                    </flux:button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        let equipmentIndex = {{ count(old('equipment', $room->equipment ?? [''])) }};
        let availabilityIndex = {{ count(old('availability_hours', $room->availability_hours ?? [])) }};

        function addEquipment() {
            const container = document.getElementById('equipment-container');
            const template = `
                <div class="equipment-item flex items-center gap-3 mb-3">
                    <div class="flex-1">
                        <input 
                            type="text"
                            name="equipment[]" 
                            placeholder="e.g., Projector, Whiteboard, Video Conferencing"
                            class="w-full rounded-lg border border-neutral-200 dark:border-neutral-700 px-3 py-2 text-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800"
                        />
                    </div>
                    <button 
                        type="button" 
                        class="remove-equipment text-red-600 hover:text-red-700 p-2"
                        onclick="removeEquipment(this)"
                    >
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                        </svg>
                    </button>
                </div>
            `;
            
            const addButton = container.nextElementSibling;
            addButton.insertAdjacentHTML('beforebegin', template);
            equipmentIndex++;
        }

        function removeEquipment(button) {
            const container = button.closest('.equipment-item');
            if (document.querySelectorAll('.equipment-item').length > 1) {
                container.remove();
            }
        }

        function addAvailability() {
            const container = document.getElementById('availability-container');
            const template = `
                <div class="availability-item border border-neutral-200 dark:border-neutral-700 rounded-lg p-4">
                    <div class="flex items-center gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Day</label>
                            <select 
                                name="availability_hours[${availabilityIndex}][day]"
                                class="rounded-lg border border-neutral-200 dark:border-neutral-700 px-3 py-2 text-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800"
                            >
                                <option value="">Select day</option>
                                <option value="monday">Monday</option>
                                <option value="tuesday">Tuesday</option>
                                <option value="wednesday">Wednesday</option>
                                <option value="thursday">Thursday</option>
                                <option value="friday">Friday</option>
                                <option value="saturday">Saturday</option>
                                <option value="sunday">Sunday</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Start Time</label>
                            <input 
                                type="time" 
                                name="availability_hours[${availabilityIndex}][start_time]"
                                class="rounded-lg border border-neutral-200 dark:border-neutral-700 px-3 py-2 text-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800"
                            />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">End Time</label>
                            <input 
                                type="time" 
                                name="availability_hours[${availabilityIndex}][end_time]"
                                class="rounded-lg border border-neutral-200 dark:border-neutral-700 px-3 py-2 text-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800"
                            />
                        </div>
                        <button 
                            type="button" 
                            class="remove-availability text-red-600 hover:text-red-700 p-2 mt-6"
                            onclick="removeAvailability(this)"
                        >
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            `;
            
            container.insertAdjacentHTML('beforeend', template);
            availabilityIndex++;
        }

        function removeAvailability(button) {
            const container = button.closest('.availability-item');
            container.remove();
        }
    </script>
    @endpush
</x-layouts.app>