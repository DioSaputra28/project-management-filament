<x-filament::section>
    <div class="space-y-4">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h3 class="text-base font-semibold text-gray-950 dark:text-white">
                    Task Completion
                </h3>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    {{ $completedCount }} of {{ $totalCount }} tasks completed.
                </p>
            </div>

            <span class="inline-flex min-w-[4.5rem] justify-center rounded-full bg-primary-50 px-3 py-1 text-sm font-medium text-primary-600 dark:bg-primary-500/10 dark:text-primary-400">
                {{ number_format($percentage, 2) }}%
            </span>
        </div>

        <div class="h-2 w-full overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700" aria-hidden="true">
            <div
                class="h-full rounded-full bg-primary-500 transition-all duration-500 ease-out dark:bg-primary-400"
                style="width: {{ min(100, $percentage) }}%;"
            ></div>
        </div>

        @if ($totalCount === 0)
            <p class="text-sm text-gray-500 dark:text-gray-400">
                No tasks assigned yet. Check back once you have tasks to complete.
            </p>
        @endif
    </div>
</x-filament::section>
