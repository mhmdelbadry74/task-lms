<div class="space-y-10">
    <div>
        <h2 class="text-lg font-semibold text-gray-900">Overall stats</h2>
        <dl class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                <dt class="text-sm text-gray-500">Lessons completed</dt>
                <dd class="mt-1 text-2xl font-bold text-gray-900">{{ $totalLessonsCompleted }}</dd>
            </div>
            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                <dt class="text-sm text-gray-500">Courses enrolled</dt>
                <dd class="mt-1 text-2xl font-bold text-gray-900">{{ $totalCoursesEnrolled }}</dd>
            </div>
            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                <dt class="text-sm text-gray-500">Watch time (minutes)</dt>
                <dd class="mt-1 text-2xl font-bold text-gray-900">{{ $totalWatchMinutes }}</dd>
            </div>
        </dl>
    </div>

    @if ($resumeUrl)
        <div class="rounded-xl border border-indigo-100 bg-indigo-50 p-6">
            <h2 class="text-lg font-semibold text-indigo-900">Continue learning</h2>
            <p class="mt-1 text-sm text-indigo-800">Pick up where you left off.</p>
            <a
                href="{{ $resumeUrl }}"
                class="mt-4 inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500"
            >
                Resume lesson
            </a>
        </div>
    @endif

    @if ($certificates->isNotEmpty())
        <div>
            <h2 class="text-lg font-semibold text-gray-900">Certificates</h2>
            <ul class="mt-4 divide-y divide-gray-200 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                @foreach ($certificates as $certificate)
                    <li class="flex flex-col gap-2 px-4 py-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="font-semibold text-gray-900">{{ $certificate->course?->title ?? 'Course' }}</p>
                            <p class="text-xs text-gray-500">Issued {{ $certificate->issued_at->format('M j, Y') }}</p>
                        </div>
                        <a
                            href="{{ route('certificates.show', $certificate) }}"
                            target="_blank"
                            rel="noopener"
                            class="inline-flex shrink-0 items-center justify-center rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-1.5 text-sm font-semibold text-indigo-800 hover:bg-indigo-100"
                        >
                            Open certificate
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <div>
        <h2 class="text-lg font-semibold text-gray-900">My courses</h2>
        @if ($enrolledCourses->isEmpty())
            <p class="mt-3 text-sm text-gray-600">You are not enrolled in any courses yet. <a href="{{ route('courses.index') }}" class="font-medium text-indigo-600 hover:text-indigo-500">Browse courses</a>.</p>
        @else
            <ul class="mt-4 divide-y divide-gray-200 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                @foreach ($enrolledCourses as $row)
                    @php
                        /** @var \App\Models\Course $c */
                        $c = $row['course'];
                    @endphp
                    <li class="flex flex-col gap-3 px-4 py-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <a href="{{ route('courses.show', $c) }}" class="font-semibold text-gray-900 hover:text-indigo-600">{{ $c->title }}</a>
                            <p class="text-xs text-gray-500">{{ $row['completed'] }} / {{ $row['total'] }} lessons completed</p>
                        </div>
                        <div class="w-full sm:w-48">
                            <div class="flex items-center justify-between text-xs text-gray-600">
                                <span>Progress</span>
                                <span>{{ $row['percent'] }}%</span>
                            </div>
                            <div class="mt-1 h-2 w-full overflow-hidden rounded-full bg-gray-200">
                                <div class="h-full rounded-full bg-indigo-600" style="width: {{ $row['percent'] }}%"></div>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
