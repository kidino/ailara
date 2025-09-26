<x-layouts.app :title="$title">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl">
        <!-- Page Header -->
        <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-6">
            <flux:heading size="xl" class="mb-2">Bookings</flux:heading>
            <flux:text size="sm" variant="muted">
                Manage meeting room reservations and view booking schedules.
            </flux:text>
        </div>

        <!-- Quick Stats -->
        <div class="grid gap-4 md:grid-cols-4">
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <flux:heading size="sm" class="text-lg font-semibold">0</flux:heading>
                        <flux:text size="xs" variant="muted">Today's Bookings</flux:text>
                    </div>
                    <flux:icon name="calendar-days" class="w-6 h-6 text-blue-500" />
                </div>
            </div>
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <flux:heading size="sm" class="text-lg font-semibold">0</flux:heading>
                        <flux:text size="xs" variant="muted">Upcoming</flux:text>
                    </div>
                    <flux:icon name="clock" class="w-6 h-6 text-green-500" />
                </div>
            </div>
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <flux:heading size="sm" class="text-lg font-semibold">0</flux:heading>
                        <flux:text size="xs" variant="muted">This Week</flux:text>
                    </div>
                    <flux:icon name="chart-bar" class="w-6 h-6 text-orange-500" />
                </div>
            </div>
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <flux:heading size="sm" class="text-lg font-semibold">0</flux:heading>
                        <flux:text size="xs" variant="muted">Cancelled</flux:text>
                    </div>
                    <flux:icon name="x-circle" class="w-6 h-6 text-red-500" />
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-6">
            <div class="flex justify-between items-center mb-6">
                <flux:heading size="lg">Booking Management</flux:heading>
                <div class="flex gap-2">
                    <flux:button variant="outline" disabled>
                        <flux:icon name="calendar" class="w-4 h-4" />
                        Calendar View
                    </flux:button>
                    <flux:button variant="primary" disabled>
                        <flux:icon name="plus" class="w-4 h-4" />
                        New Booking
                    </flux:button>
                </div>
            </div>
            
            <!-- Empty State -->
            <div class="flex items-center justify-center py-12">
                <div class="text-center">
                    <flux:icon name="calendar-days" class="w-16 h-16 text-gray-400 mx-auto mb-4" />
                    <flux:heading size="lg" class="mb-2 text-gray-900 dark:text-gray-100">No bookings found</flux:heading>
                    <flux:text size="sm" variant="muted" class="mb-4">
                        Start by creating your first meeting room booking.
                    </flux:text>
                    <flux:text size="xs" variant="muted">
                        Booking management features will be available in Phase 3 of development.
                    </flux:text>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>