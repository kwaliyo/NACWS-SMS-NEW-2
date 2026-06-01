<x-filament-panels::page>
    <div class="space-y-6">
        <section
            class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm dark:border-slate-700/80 dark:bg-slate-950">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <p class="text-sm uppercase tracking-[0.24em] text-slate-500 dark:text-slate-400">BCC course
                        dashboard</p>
                    <h1 class="mt-2 text-3xl font-semibold text-slate-900 dark:text-slate-100">{{ $course->code }} sets
                    </h1>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Card view of the available course sets for
                        BCC.</p>
                </div>
                <div class="grid w-full max-w-sm grid-cols-3 gap-3 sm:grid-cols-3">
                    <div class="rounded-2xl bg-slate-50 p-4 text-center dark:bg-slate-900">
                        <p class="text-xs uppercase tracking-[0.24em] text-slate-500 dark:text-slate-400">Sets</p>
                        <p class="mt-3 text-2xl font-semibold text-slate-900 dark:text-slate-100">
                            {{ $totalCourseSets }}</p>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4 text-center dark:bg-slate-900">
                        <p class="text-xs uppercase tracking-[0.24em] text-slate-500 dark:text-slate-400">Enrollments
                            total</p>
                        <p class="mt-3 text-2xl font-semibold text-slate-900 dark:text-slate-100">
                            {{ $totalEnrollments }}</p>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4 text-center dark:bg-slate-900">
                        <p class="text-xs uppercase tracking-[0.24em] text-slate-500 dark:text-slate-400">Results total
                        </p>
                        <p class="mt-3 text-2xl font-semibold text-slate-900 dark:text-slate-100">
                            {{ $totalResults }}</p>
                    </div>
                </div>
            </div>
        </section>

        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($courseSets as $set)
                <article
                    class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-700/80 dark:bg-slate-950">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs uppercase tracking-[0.24em] text-slate-500 dark:text-slate-400">
                                {{ $course->code }}</p>
                            <h2 class="mt-2 text-xl font-semibold text-slate-900 dark:text-slate-100">
                                {{ $set->display_name }}</h2>
                        </div>
                        <span
                            class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700 dark:bg-slate-800 dark:text-slate-200">{{ $set->status?->value ?? 'N/A' }}</span>
                    </div>

                    @php
                        $resultsCount = $set->results->count();
                        $averageScore = $resultsCount ? number_format($set->results->avg('average_score'), 2) : 'N/A';
                        $passRate = $resultsCount
                            ? round(
                                    ($set->results
                                        ->filter(fn($result) => strcasecmp($result->remark, 'pass') === 0)
                                        ->count() /
                                        $resultsCount) *
                                        100,
                                ) . '%'
                            : 'N/A';
                        $latestPublished = optional($set->results->max('published_at'))->format('M j, Y') ?? 'N/A';
                    @endphp

                    <div class="mt-5 space-y-3 text-sm text-slate-600 dark:text-slate-300">
                        <p>Enrollments: <span
                                class="font-semibold text-slate-900 dark:text-slate-100">{{ $set->enrollments_count }}</span>
                        </p>
                        <p>Results: <span
                                class="font-semibold text-slate-900 dark:text-slate-100">{{ $set->results_count }}</span>
                        </p>
                        <p>Average: <span
                                class="font-semibold text-slate-900 dark:text-slate-100">{{ $averageScore }}</span>
                        </p>
                        <p>Pass rate: <span
                                class="font-semibold text-slate-900 dark:text-slate-100">{{ $passRate }}</span>
                        </p>
                        <p>Latest published: <span
                                class="font-semibold text-slate-900 dark:text-slate-100">{{ $latestPublished }}</span>
                        </p>
                        <p>Start: <span
                                class="font-semibold text-slate-900 dark:text-slate-100">{{ optional($set->start_date)->format('M j, Y') ?? 'TBD' }}</span>
                        </p>
                        <p>End: <span
                                class="font-semibold text-slate-900 dark:text-slate-100">{{ optional($set->end_date)->format('M j, Y') ?? 'TBD' }}</span>
                        </p>
                    </div>

                    <div class="mt-6 flex flex-col gap-3 border-t border-slate-200 pt-6 dark:border-slate-700">
                        <a href="{{ route('filament.admin.curriculum.resources.courses.enrollments', $set->id) }}"
                            class="inline-flex items-center justify-center gap-2 rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-slate-200">
                            View Enrolled Students
                        </a>
                        <a href="{{ App\Filament\Resources\CourseSetsResource::getUrl('module-results', ['record' => $set->id]) }}"
                            class="inline-flex items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-900 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:hover:bg-slate-900">
                            View Module Results
                        </a>
                    </div>
                </article>
            @empty
                <div
                    class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-6 text-center text-slate-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-400">
                    No course sets found for BCC.
                </div>
            @endforelse
        </div>

        @if ($courseSets->hasPages())
            <div
                class="mt-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-700/80 dark:bg-slate-950">
                @include('filament.resources.courses-resource.pages.course-sets-pagination', [
                    'paginator' => $courseSets,
                ])
            </div>
        @endif
    </div>
</x-filament-panels::page>
