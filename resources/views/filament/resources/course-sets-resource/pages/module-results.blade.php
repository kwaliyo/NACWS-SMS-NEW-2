<x-filament-panels::page>
    <div class="space-y-6">
        <section
            class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm dark:border-slate-700/80 dark:bg-slate-950">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <p class="text-sm uppercase tracking-[0.24em] text-slate-500 dark:text-slate-400">Module result
                        details</p>
                    <h1 class="mt-2 text-3xl font-semibold text-slate-900 dark:text-slate-100">
                        {{ $courseSet->display_name }}</h1>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Module-level results for this course set.
                    </p>
                </div>
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <a href="{{ App\Filament\Resources\CourseSetsResource::getUrl('view', ['record' => $courseSet->id]) }}"
                        class="inline-flex items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-900 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:hover:bg-slate-900">
                        Back to Set
                    </a>
                </div>
            </div>
        </section>

        <div
            class="overflow-x-auto rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-700/80 dark:bg-slate-950">
            <table class="min-w-full text-left text-sm text-slate-600 dark:text-slate-300">
                <thead class="bg-slate-50 text-slate-700 dark:bg-slate-900 dark:text-slate-300">
                    <tr>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Service No</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Student</th>
                        @foreach ($modules as $module)
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">{{ $module['name'] }}</th>
                        @endforeach
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Average</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Grade</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Remark</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Published</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($studentResults as $result)
                        <tr class="border-b border-slate-200 dark:border-slate-800">
                            <td class="whitespace-nowrap px-4 py-3">{{ $result['student_service_number'] }}</td>
                            <td class="whitespace-nowrap px-4 py-3 font-medium text-slate-900 dark:text-slate-100">
                                {{ $result['student_name'] }}</td>
                            @foreach ($modules as $module)
                                <td class="whitespace-nowrap px-4 py-3">
                                    {{ $result['module_scores'][$module['id']] ?? 'N/A' }}</td>
                            @endforeach
                            <td class="whitespace-nowrap px-4 py-3">{{ $result['average_score'] }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $result['grade'] }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $result['remark'] }}</td>
                            <td class="whitespace-nowrap px-4 py-3">
                                {{ optional($result['published_at'])->format('M j, Y') ?? 'N/A' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-4 py-8 text-center text-slate-500 dark:text-slate-400"
                                colspan="{{ 6 + count($modules) }}">
                                No module results found for this course set.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-filament-panels::page>
