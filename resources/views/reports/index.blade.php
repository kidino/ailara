<x-layouts.app :title="$title">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl">
        <!-- Page Header -->
        <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-6">
            <flux:heading size="xl" class="mb-2">Reports & Analytics</flux:heading>
            <flux:text size="sm" variant="muted">
                View usage statistics, room utilization, and booking trends.
            </flux:text>
        </div>

        <!-- Quick Stats -->
        <div class="grid gap-4 md:grid-cols-4">
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <flux:heading size="sm" class="text-lg font-semibold">0%</flux:heading>
                        <flux:text size="xs" variant="muted">Overall Utilization</flux:text>
                    </div>
                    <flux:icon name="chart-pie" class="w-6 h-6 text-blue-500" />
                </div>
            </div>
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <flux:heading size="sm" class="text-lg font-semibold">0</flux:heading>
                        <flux:text size="xs" variant="muted">Peak Hours</flux:text>
                    </div>
                    <flux:icon name="clock" class="w-6 h-6 text-green-500" />
                </div>
            </div>
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <flux:heading size="sm" class="text-lg font-semibold">0%</flux:heading>
                        <flux:text size="xs" variant="muted">Cancellation Rate</flux:text>
                    </div>
                    <flux:icon name="x-circle" class="w-6 h-6 text-orange-500" />
                </div>
            </div>
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <flux:heading size="sm" class="text-lg font-semibold">0</flux:heading>
                        <flux:text size="xs" variant="muted">Avg. Meeting Duration</flux:text>
                    </div>
                    <flux:icon name="clock" class="w-6 h-6 text-purple-500" />
                </div>
            </div>
        </div>

        <!-- Reports Grid -->
        <div class="grid gap-6 lg:grid-cols-2">
            <!-- Room Utilization -->
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-6">
                <flux:heading size="lg" class="mb-4">Room Utilization</flux:heading>
                <div class="flex items-center justify-center py-8">
                    <div class="text-center">
                        <flux:icon name="chart-bar" class="w-12 h-12 text-gray-400 mx-auto mb-2" />
                        <flux:text size="sm" variant="muted">Utilization chart will appear here</flux:text>
                    </div>
                </div>
            </div>

            <!-- Booking Trends -->
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-6">
                <flux:heading size="lg" class="mb-4">Booking Trends</flux:heading>
                <div class="flex items-center justify-center py-8">
                    <div class="text-center">
                        <flux:icon name="chart-line" class="w-12 h-12 text-gray-400 mx-auto mb-2" />
                        <flux:text size="sm" variant="muted">Trend analysis will appear here</flux:text>
                    </div>
                </div>
            </div>
        </div>

        <!-- Export Options -->
        <div class="bg-white dark:bg-zinc-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-6">
            <flux:heading size="lg" class="mb-4">Export Reports</flux:heading>
            <div class="flex gap-3">
                <flux:button variant="outline" disabled>
                    <flux:icon name="document-text" class="w-4 h-4" />
                    Export PDF
                </flux:button>
                <flux:button variant="outline" disabled>
                    <flux:icon name="table-cells" class="w-4 h-4" />
                    Export Excel
                </flux:button>
                <flux:button variant="outline" disabled>
                    <flux:icon name="chart-bar" class="w-4 h-4" />
                    Custom Report
                </flux:button>
            </div>
            <flux:text size="xs" variant="muted" class="mt-3">
                Export functionality will be available in Phase 5 of development.
            </flux:text>
        </div>
    </div>
</x-layouts.app>