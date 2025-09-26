<x-layouts.app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl">
        <!-- Welcome Section -->
        <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-6">
            <flux:heading size="xl" class="mb-2">Welcome back, {{ auth()->user()->name }}!</flux:heading>
            <flux:text size="sm" variant="muted">
                Manage your meeting room bookings efficiently. Here's what's happening today.
            </flux:text>
        </div>

        <!-- Stats Cards -->
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            <!-- Total Rooms -->
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <flux:heading size="lg" class="text-2xl font-bold">0</flux:heading>
                        <flux:text size="sm" variant="muted">Total Rooms</flux:text>
                    </div>
                    <flux:icon name="building-office" class="w-8 h-8 text-blue-500" />
                </div>
            </div>

            <!-- Today's Bookings -->
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <flux:heading size="lg" class="text-2xl font-bold">0</flux:heading>
                        <flux:text size="sm" variant="muted">Today's Bookings</flux:text>
                    </div>
                    <flux:icon name="calendar-days" class="w-8 h-8 text-green-500" />
                </div>
            </div>

            <!-- Available Rooms -->
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <flux:heading size="lg" class="text-2xl font-bold">0</flux:heading>
                        <flux:text size="sm" variant="muted">Available Now</flux:text>
                    </div>
                    <flux:icon name="check-circle" class="w-8 h-8 text-emerald-500" />
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="grid gap-4 lg:grid-cols-2">
            <!-- Quick Actions -->
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-6">
                <flux:heading size="lg" class="mb-4">Quick Actions</flux:heading>
                <div class="space-y-3">
                    <flux:button variant="primary" size="sm" class="w-full justify-start" disabled>
                        <flux:icon name="plus" class="w-4 h-4" />
                        Add New Booking
                    </flux:button>
                    <flux:button variant="outline" size="sm" class="w-full justify-start" disabled>
                        <flux:icon name="building-office-2" class="w-4 h-4" />
                        Manage Rooms
                    </flux:button>
                    <flux:button variant="outline" size="sm" class="w-full justify-start" disabled>
                        <flux:icon name="calendar" class="w-4 h-4" />
                        View Calendar
                    </flux:button>
                </div>
                <flux:text size="xs" variant="muted" class="mt-3">
                    Actions will be enabled as features are implemented
                </flux:text>
            </div>

            <!-- Recent Activity -->
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-6">
                <flux:heading size="lg" class="mb-4">Recent Activity</flux:heading>
                <div class="space-y-3">
                    <div class="flex items-center justify-center py-8">
                        <div class="text-center">
                            <flux:icon name="inbox" class="w-12 h-12 text-gray-400 mx-auto mb-2" />
                            <flux:text size="sm" variant="muted">No recent activity</flux:text>
                            <flux:text size="xs" variant="muted">Activity will appear here once bookings are made</flux:text>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Upcoming Features -->
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-blue-950/50 dark:to-indigo-950/50 rounded-xl border border-blue-200 dark:border-blue-800 p-6">
            <flux:heading size="lg" class="mb-4 text-blue-900 dark:text-blue-100">Coming Soon</flux:heading>
            <div class="grid gap-3 md:grid-cols-2 lg:grid-cols-4">
                <div class="flex items-center space-x-2">
                    <flux:icon name="building-office" class="w-5 h-5 text-blue-600" />
                    <flux:text size="sm" class="text-blue-800 dark:text-blue-200">Room Management</flux:text>
                </div>
                <div class="flex items-center space-x-2">
                    <flux:icon name="calendar-days" class="w-5 h-5 text-blue-600" />
                    <flux:text size="sm" class="text-blue-800 dark:text-blue-200">Booking System</flux:text>
                </div>
                <div class="flex items-center space-x-2">
                    <flux:icon name="chart-bar" class="w-5 h-5 text-blue-600" />
                    <flux:text size="sm" class="text-blue-800 dark:text-blue-200">Analytics</flux:text>
                </div>
                <div class="flex items-center space-x-2">
                    <flux:icon name="bell" class="w-5 h-5 text-blue-600" />
                    <flux:text size="sm" class="text-blue-800 dark:text-blue-200">Notifications</flux:text>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
