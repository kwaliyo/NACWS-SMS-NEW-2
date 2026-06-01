<x-filament-panels::page>
    <div class="space-y-6">
        <section
            class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm dark:border-slate-700/80 dark:bg-slate-950">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <p class="text-sm uppercase tracking-[0.24em] text-slate-500 dark:text-slate-400">IC3 results
                        dashboard</p>
                    <h1 class="mt-2 text-3xl font-semibold text-slate-900 dark:text-slate-100">{{ $course->code }}
                        results</h1>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Card view of results grouped by course
                        set.</p>
                </div>
                <div class="grid w-full max-w-sm grid-cols-3 gap-3 sm:grid-cols-3">
                    <div class="rounded-2xl bg-slate-50 p-4 text-center dark:bg-slate-900">
                        <p class="text-xs uppercase tracking-[0.24em] text-slate-500 dark:text-slate-400">Course sets</p>
                        <p class="mt-3 text-2xl font-semibold text-slate-900 dark:text-slate-100">
                            {{ $course->courseSets->count() }}</p>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4 text-center dark:bg-slate-900">
                        <p class="text-xs uppercase tracking-[0.24em] text-slate-500 dark:text-slate-400">Total results
                        </p>
                        <p class="mt-3 text-2xl font-semibold text-slate-900 dark:text-slate-100">{{ $resultsCount }}
                        </p>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4 text-center dark:bg-slate-900">
                        <p class="text-xs uppercase tracking-[0.24em] text-slate-500 dark:text-slate-400">Avg score</p>
                        <p class="mt-3 text-2xl font-semibold text-slate-900 dark:text-slate-100">{{ $averageScore }}
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($courseSetCards as $card)
                <article
                    class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-700/80 dark:bg-slate-950">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs uppercase tracking-[0.24em] text-slate-500 dark:text-slate-400">
                                {{ $course->code }}</p>
                            <h2 class="mt-2 text-xl font-semibold text-slate-900 dark:text-slate-100">
                                {{ $card['display_name'] }}</h2>
                        </div>
                        <span
                            class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700 dark:bg-slate-800 dark:text-slate-200">{{ $card['status'] }}</span>
                    </div>

                    <div class="mt-5 space-y-3 text-sm text-slate-600 dark:text-slate-300">
                        <p>Results: <span
                                class="font-semibold text-slate-900 dark:text-slate-100">{{ $card['results_count'] }}</span>
                        </p>
                        <p>Average: <span
                                class="font-semibold text-slate-900 dark:text-slate-100">{{ $card['average_score'] }}</span>
                        </p>
                        <p>Pass rate: <span
                                class="font-semibold text-slate-900 dark:text-slate-100">{{ $card['pass_rate'] }}</span>
                        </p>
                        <p>Latest published: <span
                                class="font-semibold text-slate-900 dark:text-slate-100">{{ optional($card['latest_published'])->format('M j, Y') ?? 'N/A' }}</span>
                        </p>
                    </div>

                    <div class="mt-6 pt-6 border-t border-slate-200 dark:border-slate-700">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                            <a href="{{ $card['enrollment_url'] }}"
                                class="inline-flex items-center justify-center gap-2 rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-slate-200">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                View Enrolled Students
                            </a>
                            <a href="{{ $card['details_url'] }}"
                                class="inline-flex items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-900 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:hover:bg-slate-900">
                                View Set Results
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div
                    class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-6 text-center text-slate-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-400">
                    No results found for IC3.
                </div>
            @endforelse
        </div>
    </div>
</x-filament-panels::page>
