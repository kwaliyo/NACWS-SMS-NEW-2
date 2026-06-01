<x-filament-panels::page>
    @php
        $student = $this->record->loadMissing([
            'courseSets.course',
            'enrollments.courseSet.course',
            'results.courseSet.course',
        ]);

        $courseSets = $student->courseSets;
        $results = $student->results->sortByDesc('published_at')->take(5);
        $enrollments = $student->enrollments->sortByDesc('enrolled_at');
        $latestEnrollment = $enrollments->first();
        $studentSince = $latestEnrollment?->enrolled_at?->format('F j, Y');
    @endphp

    <div class="space-y-6">
        <section
            class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm dark:border-slate-700/80 dark:bg-slate-950">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div class="space-y-3">
                    <p class="text-sm uppercase tracking-[0.24em] text-slate-500 dark:text-slate-400">Student profile</p>
                    <div class="flex items-center gap-4">
                        <div>
                            <h1 class="text-3xl font-semibold text-slate-900 dark:text-slate-100">
                                {{ $student->full_name }}</h1>
                            <p class="text-sm text-slate-500 dark:text-slate-400">Service number: <span
                                    class="font-medium text-slate-700 dark:text-slate-200">{{ $student->service_number }}</span>
                            </p>
                        </div>
                        <span
                            class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-sm font-medium text-slate-700 dark:bg-slate-800 dark:text-slate-200">
                            {{ $student->courseSets->count() }} enrolled
                            {{ $student->courseSets->count() === 1 ? 'course' : 'courses' }}
                        </span>
                    </div>
                </div>

                <div class="grid w-full max-w-sm grid-cols-2 gap-3 sm:grid-cols-3">
                    <div class="rounded-2xl bg-slate-50 p-4 text-center dark:bg-slate-900">
                        <p class="text-xs uppercase tracking-[0.24em] text-slate-500 dark:text-slate-400">Enrollments
                        </p>
                        <p class="mt-3 text-2xl font-semibold text-slate-900 dark:text-slate-100">
                            {{ $student->enrollments->count() }}</p>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4 text-center dark:bg-slate-900">
                        <p class="text-xs uppercase tracking-[0.24em] text-slate-500 dark:text-slate-400">Results</p>
                        <p class="mt-3 text-2xl font-semibold text-slate-900 dark:text-slate-100">
                            {{ $student->results->count() }}</p>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4 text-center dark:bg-slate-900">
                        <p class="text-xs uppercase tracking-[0.24em] text-slate-500 dark:text-slate-400">Joined</p>
                        <p class="mt-3 text-xl font-semibold text-slate-900 dark:text-slate-100">
                            {{ $studentSince ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </section>

        <div class="grid gap-6 lg:grid-cols-[1.3fr_0.7fr]">
            <section
                class="space-y-6 rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm dark:border-slate-700/80 dark:bg-slate-950">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl bg-slate-50 p-5 dark:bg-slate-900">
                        <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Email</p>
                        <a href="mailto:{{ $student->email }}"
                            class="mt-2 block text-base font-semibold text-slate-900 hover:text-sky-600">{{ $student->email ?? 'Not provided' }}</a>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-5 dark:bg-slate-900">
                        <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Phone</p>
                        <p class="mt-2 text-base font-semibold text-slate-900 dark:text-slate-100">
                            {{ $student->phone ?? 'Not provided' }}
                        </p>
                    </div>
                </div>

                <div
                    class="rounded-2xl border border-slate-200/80 bg-slate-50 p-5 dark:border-slate-700/80 dark:bg-slate-900">
                    <p class="text-sm font-medium uppercase tracking-[0.18em] text-slate-500 dark:text-slate-400">
                        Academic summary</p>
                    <div class="mt-4 grid gap-4 sm:grid-cols-3">
                        <div>
                            <p class="text-xs uppercase tracking-[0.24em] text-slate-500">Active course sets</p>
                            <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $courseSets->count() }}</p>
                        </div>
                        <div>
                            <p class="text-xs uppercase tracking-[0.24em] text-slate-500">Latest result</p>
                            <p class="mt-2 text-2xl font-semibold text-slate-900">
                                {{ $results->first()?->grade ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-xs uppercase tracking-[0.24em] text-slate-500">Average score</p>
                            <p class="mt-2 text-2xl font-semibold text-slate-900">
                                {{ $results->first()?->average_score ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            </section>

            <aside
                class="space-y-6 rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm dark:border-slate-700/80 dark:bg-slate-950">
                <div>
                    <p class="text-sm uppercase tracking-[0.24em] text-slate-500 dark:text-slate-400">Student details
                    </p>
                    <dl class="mt-5 grid gap-4 text-sm text-slate-700 dark:text-slate-300 sm:grid-cols-2">
                        <div>
                            <dt class="font-medium text-slate-500 dark:text-slate-400">First name</dt>
                            <dd class="mt-1 text-slate-900 dark:text-slate-100">
                                {{ $student->firstname ?? ($student->first_name ?? 'N/A') }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-slate-500 dark:text-slate-400">Last name</dt>
                            <dd class="mt-1 text-slate-900 dark:text-slate-100">
                                {{ $student->surname ?? ($student->last_name ?? 'N/A') }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-slate-500 dark:text-slate-400">Middle name</dt>
                            <dd class="mt-1 text-slate-900 dark:text-slate-100">{{ $student->middlename ?? 'N/A' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="font-medium text-slate-500 dark:text-slate-400">Service number</dt>
                            <dd class="mt-1 text-slate-900 dark:text-slate-100">{{ $student->service_number }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-slate-500 dark:text-slate-400">Status</dt>
                            <dd class="mt-1 text-slate-900 dark:text-slate-100">
                                {{ $student->enrollments->pluck('status')->unique()->map(fn($status) => is_object($status) ? $status->value : $status)->join(', ') ?: 'None' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="font-medium text-slate-500 dark:text-slate-400">Sex</dt>
                            <dd class="mt-1 text-slate-900 dark:text-slate-100">{{ $student->sex ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-slate-500 dark:text-slate-400">Date of Birth</dt>
                            <dd class="mt-1 text-slate-900 dark:text-slate-100">
                                {{ optional($student->date_of_birth)->format('M j, Y') ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-slate-500 dark:text-slate-400">Blood Group</dt>
                            <dd class="mt-1 text-slate-900 dark:text-slate-100">{{ $student->blood_group ?? 'N/A' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="font-medium text-slate-500 dark:text-slate-400">Religion</dt>
                            <dd class="mt-1 text-slate-900 dark:text-slate-100">{{ $student->religion ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-slate-500 dark:text-slate-400">Qualifications</dt>
                            <dd class="mt-1 text-slate-900 dark:text-slate-100">{{ $student->qualifications ?? 'N/A' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="font-medium text-slate-500 dark:text-slate-400">Passport</dt>
                            <dd class="mt-1 text-slate-900 dark:text-slate-100">{{ $student->passport ?? 'N/A' }}</dd>
                    </dl>
                </div>
            </aside>
            <div class="grid gap-6 lg:grid-cols-[1fr_1fr]">
                <section
                    class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm dark:border-slate-700/80 dark:bg-slate-950">
                    <h2 class="mb-4 text-lg font-semibold text-slate-900 dark:text-slate-100">Military/Service Details
                    </h2>
                    <dl class="space-y-4 text-sm text-slate-700 dark:text-slate-300">
                        <div class="flex justify-between">
                            <dt class="font-medium text-slate-500 dark:text-slate-400">Arm of Service</dt>
                            <dd class="text-slate-900 dark:text-slate-100">{{ $student->arm_of_service ?? 'N/A' }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="font-medium text-slate-500 dark:text-slate-400">Rank</dt>
                            <dd class="text-slate-900 dark:text-slate-100">{{ $student->rank ?? 'N/A' }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="font-medium text-slate-500 dark:text-slate-400">Corp</dt>
                            <dd class="text-slate-900 dark:text-slate-100">{{ $student->corp ?? 'N/A' }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="font-medium text-slate-500 dark:text-slate-400">Formation</dt>
                            <dd class="text-slate-900 dark:text-slate-100">{{ $student->formation ?? 'N/A' }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="font-medium text-slate-500 dark:text-slate-400">Date of Entry Course</dt>
                            <dd class="text-slate-900 dark:text-slate-100">
                                {{ optional($student->date_of_ec)->format('M j, Y') ?? 'N/A' }}</dd>
                        </div>
                    </dl>
                </section>
                <section
                    class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm dark:border-slate-700/80 dark:bg-slate-950">
                    <h2 class="mb-4 text-lg font-semibold text-slate-900 dark:text-slate-100">Contact & Banking</h2>
                    <dl class="space-y-4 text-sm text-slate-700 dark:text-slate-300">
                        <div>
                            <dt class="font-medium text-slate-500 dark:text-slate-400">Address</dt>
                            <dd class="mt-1 text-slate-900 dark:text-slate-100">{{ $student->address ?? 'N/A' }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="font-medium text-slate-500 dark:text-slate-400">State</dt>
                            <dd class="text-slate-900 dark:text-slate-100">{{ $student->state ?? 'N/A' }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="font-medium text-slate-500 dark:text-slate-400">LGA</dt>
                            <dd class="text-slate-900 dark:text-slate-100">{{ $student->lga ?? 'N/A' }}</dd>
                        </div>
                        <div class="border-t border-slate-200 pt-3 dark:border-slate-700">
                            <dt class="font-medium text-slate-500 dark:text-slate-400">Bank Name</dt>
                            <dd class="mt-1 text-slate-900 dark:text-slate-100">{{ $student->bank_name ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-slate-500 dark:text-slate-400">Account Number</dt>
                            <dd class="mt-1 text-slate-900 dark:text-slate-100">
                                {{ $student->bank_account_number ?? 'N/A' }}</dd>
                        </div>
                    </dl>
                </section>
            </div>

            <section
                class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm dark:border-slate-700/80 dark:bg-slate-950">
                <h2 class="mb-4 text-lg font-semibold text-slate-900 dark:text-slate-100">Next of Kin</h2>
                <dl class="grid gap-4 text-sm text-slate-700 dark:text-slate-300 sm:grid-cols-2">
                    <div>
                        <dt class="font-medium text-slate-500 dark:text-slate-400">Name</dt>
                        <dd class="mt-1 text-slate-900 dark:text-slate-100">{{ $student->nok_name ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-slate-500 dark:text-slate-400">Phone Number</dt>
                        <dd class="mt-1 text-slate-900 dark:text-slate-100">{{ $student->nok_phone_number ?? 'N/A' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="font-medium text-slate-500 dark:text-slate-400">Relationship</dt>
                        <dd class="mt-1 text-slate-900 dark:text-slate-100">{{ $student->nok_relationship ?? 'N/A' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="font-medium text-slate-500 dark:text-slate-400">Address</dt>
                        <dd class="mt-1 text-slate-900 dark:text-slate-100">{{ $student->nok_address ?? 'N/A' }}</dd>
                    </div>
                </dl>
            </section>

        </div>

        <div class="grid gap-6 xl:grid-cols-[1.4fr_1fr]">
            <section
                class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm dark:border-slate-700/80 dark:bg-slate-950">
                <div class="mb-6 flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Enrollment history</h2>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Recent course sets and enrollment status.
                        </p>
                    </div>
                </div>

                @if ($courseSets->isNotEmpty())
                    <div class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700">
                        <table
                            class="min-w-full divide-y divide-slate-200 text-sm text-left text-slate-700 dark:divide-slate-700 dark:text-slate-300">
                            <thead
                                class="bg-slate-50 text-xs uppercase tracking-[0.24em] text-slate-500 dark:bg-slate-900 dark:text-slate-400">
                                <tr>
                                    <th class="px-4 py-3">Course set</th>
                                    <th class="px-4 py-3">Course code</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3">Enrolled</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 bg-white dark:divide-slate-700 dark:bg-slate-950">
                                @foreach ($courseSets as $courseSet)
                                    <tr>
                                        <td class="px-4 py-4 font-medium text-slate-900 dark:text-slate-100">
                                            {{ $courseSet->display_name }}
                                        </td>
                                        <td class="px-4 py-4 text-slate-900 dark:text-slate-100">
                                            {{ $courseSet->course?->code ?? 'N/A' }}</td>
                                        <td class="px-4 py-4 text-slate-900 dark:text-slate-100">
                                            {{ $courseSet->pivot?->status?->value ?? ($courseSet->status?->value ?? 'N/A') }}
                                        </td>
                                        <td class="px-4 py-4 text-slate-900 dark:text-slate-100">
                                            {{ optional($courseSet->pivot?->enrolled_at)->format('M j, Y') ?? 'N/A' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div
                        class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-6 text-center text-slate-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-400">
                        No enrollments found for this student.
                    </div>
                @endif
            </section>

            <section
                class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm dark:border-slate-700/80 dark:bg-slate-950">
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Latest results</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Up to 5 most recent published results.</p>
                </div>

                @if ($results->isNotEmpty())
                    <div class="space-y-4">
                        @foreach ($results as $result)
                            <div
                                class="rounded-2xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-700 dark:bg-slate-900">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                                            {{ $result->courseSet?->display_name ?? 'Result' }}</p>
                                        <p
                                            class="mt-1 text-xs uppercase tracking-[0.24em] text-slate-500 dark:text-slate-400">
                                            Published
                                            {{ optional($result->published_at)->format('M j, Y') ?? 'Pending' }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-2xl font-semibold text-slate-900 dark:text-slate-100">
                                            {{ $result->grade ?? 'N/A' }}
                                        </p>
                                        <p class="text-sm text-slate-500 dark:text-slate-400">Average
                                            {{ $result->average_score ?? 'N/A' }}
                                        </p>
                                    </div>
                                </div>
                                <div class="mt-4 grid gap-3 sm:grid-cols-3">
                                    <div>
                                        <p
                                            class="text-xs uppercase tracking-[0.24em] text-slate-500 dark:text-slate-400">
                                            Total score</p>
                                        <p class="mt-1 text-sm font-semibold text-slate-700 dark:text-slate-200">
                                            {{ $result->total_score ?? 'N/A' }}</p>
                                    </div>
                                    <div>
                                        <p
                                            class="text-xs uppercase tracking-[0.24em] text-slate-500 dark:text-slate-400">
                                            Remark</p>
                                        <p class="mt-1 text-sm font-semibold text-slate-700 dark:text-slate-200">
                                            {{ $result->remark ?? 'N/A' }}</p>
                                    </div>
                                    <div>
                                        <p
                                            class="text-xs uppercase tracking-[0.24em] text-slate-500 dark:text-slate-400">
                                            Recorded by</p>
                                        <p class="mt-1 text-sm font-semibold text-slate-700 dark:text-slate-200">
                                            {{ $result->creator?->name ?? 'System' }}</p>
                                    </div>
                                </div>

                                @if ($result->items->isNotEmpty())
                                    <div
                                        class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-slate-700 dark:bg-slate-950">
                                        <div
                                            class="bg-slate-100 px-4 py-3 text-xs uppercase tracking-[0.24em] text-slate-500 dark:bg-slate-900 dark:text-slate-400">
                                            Module scores</div>
                                        <table
                                            class="min-w-full divide-y divide-slate-200 text-sm text-left text-slate-700 dark:divide-slate-700 dark:text-slate-300">
                                            <thead
                                                class="bg-slate-50 text-xs uppercase tracking-[0.24em] text-slate-500 dark:bg-slate-900 dark:text-slate-400">
                                                <tr>
                                                    <th class="px-4 py-3">Module</th>
                                                    <th class="px-4 py-3">Score</th>
                                                    <th class="px-4 py-3">Grade</th>
                                                    <th class="px-4 py-3">Remark</th>
                                                </tr>
                                            </thead>
                                            <tbody
                                                class="divide-y divide-slate-200 bg-white dark:divide-slate-700 dark:bg-slate-950">
                                                @foreach ($result->items as $item)
                                                    <tr>
                                                        <td
                                                            class="px-4 py-3 font-medium text-slate-900 dark:text-slate-100">
                                                            {{ $item->module?->name ?? 'Unknown module' }}</td>
                                                        <td class="px-4 py-3 text-slate-900 dark:text-slate-100">
                                                            {{ $item->score ?? 'N/A' }}</td>
                                                        <td class="px-4 py-3 text-slate-900 dark:text-slate-100">
                                                            {{ $item->grade ?? 'N/A' }}</td>
                                                        <td class="px-4 py-3 text-slate-900 dark:text-slate-100">
                                                            {{ $item->remark ?? 'N/A' }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div
                        class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-6 text-center text-slate-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-400">
                        This student has no published results yet.
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-filament-panels::page>
