@php
    use App\Support\LevelBadge;
@endphp

<section class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
    @if (session('status') === 'enrollment-required')
        <div
            class="mb-6 flex items-start justify-between gap-4 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-950 shadow-sm"
            x-data="{ open: true }"
            x-show="open"
            x-transition
        >
            <p class="font-medium">
                Enroll in this course to watch lessons and track your progress.
            </p>
            <button type="button" class="shrink-0 text-amber-800 underline hover:text-amber-950" @click="open = false">
                Dismiss
            </button>
        </div>
    @endif

    @if (session('status') === 'enrollment-success')
        <div
            class="mb-6 flex items-start justify-between gap-4 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-950 shadow-sm"
            x-data="{ open: true }"
            x-show="open"
            x-transition
        >
            <p class="font-medium">You are enrolled. Start with any lesson below.</p>
            <button type="button" class="shrink-0 text-emerald-800 underline hover:text-emerald-950" @click="open = false">
                Dismiss
            </button>
        </div>
    @endif

    @if (session('status') === 'already-enrolled')
        <div
            class="mb-6 flex items-start justify-between gap-4 rounded-xl border border-gray-200 bg-gray-50 p-4 text-sm text-gray-800 shadow-sm"
            x-data="{ open: true }"
            x-show="open"
            x-transition
        >
            <p class="font-medium">You are already enrolled in this course.</p>
            <button type="button" class="shrink-0 text-gray-600 underline hover:text-gray-900" @click="open = false">
                Dismiss
            </button>
        </div>
    @endif

    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="relative h-48 w-full bg-gray-200 sm:h-56">
            @if ($course->cover_image)
                <img src="{{ $course->cover_image }}" alt="" class="h-full w-full object-cover" />
            @elseif ($course->thumbnail)
                <img src="{{ $course->thumbnail }}" alt="" class="h-full w-full object-cover" />
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
            <div class="absolute bottom-4 left-4 right-4 flex flex-wrap items-end gap-2 sm:bottom-6 sm:left-6 sm:right-6">
                <span class="rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-indigo-800 shadow-sm">
                    {{ $course->category?->name ?? 'Uncategorized' }}
                </span>
                <span class="rounded-full bg-white/90 px-3 py-1 text-xs font-semibold shadow-sm {{ LevelBadge::classes($course->level?->name) }}">
                    {{ $course->level?->name ?? 'Level' }}
                </span>
            </div>
        </div>

        <div class="border-b border-gray-200 p-6 sm:p-8">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
                <div class="space-y-4">
                    <h1 class="text-3xl font-bold tracking-tight text-gray-900">{{ $course->title }}</h1>

                    <div class="flex flex-wrap items-center gap-4 text-sm text-gray-600">
                        <div class="flex items-center gap-2">
                            @if ($course->instructor?->avatar)
                                <img
                                    src="{{ $course->instructor->avatar }}"
                                    alt=""
                                    class="h-10 w-10 rounded-full object-cover"
                                />
                            @else
                                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gray-200 text-sm font-semibold text-gray-600">
                                    {{ strtoupper(substr($course->instructor?->name ?? 'I', 0, 1)) }}
                                </div>
                            @endif
                            <span class="font-medium text-gray-900">{{ $course->instructor?->name ?? 'Unknown instructor' }}</span>
                        </div>

                        @if (! is_null($course->rating))
                            <span class="text-gray-700">Rating {{ number_format((float) $course->rating, 1) }}</span>
                        @endif

                        <span>{{ $course->enrollments_count }} enrolled</span>
                        <span>{{ $course->published_lessons_count }} lessons</span>
                    </div>
                </div>

                <div class="w-full max-w-xs rounded-xl border border-gray-200 bg-gray-50 p-4">
                    @if ($this->isEnrolled)
                        <div class="inline-flex w-full items-center justify-center rounded-lg border border-emerald-300 bg-emerald-50 px-4 py-2.5 text-sm font-semibold text-emerald-700">
                            You are Enrolled
                        </div>
                        @if ($this->studentCertificate)
                            <a
                                href="{{ route('certificates.show', $this->studentCertificate) }}"
                                target="_blank"
                                rel="noopener"
                                class="mt-3 flex w-full items-center justify-center rounded-lg border border-indigo-200 bg-white px-4 py-2 text-sm font-semibold text-indigo-700 hover:bg-indigo-50"
                            >
                                View certificate
                            </a>
                        @endif
                    @else
                        <livewire:courses.course-enrollment :course="$course" wire:key="course-enroll-{{ $course->id }}" />
                    @endif
                </div>
            </div>
        </div>

        @if (filled($course->promo_video_url))
            <div id="course-preview" class="scroll-mt-8 border-b border-gray-200 bg-gray-950 px-6 py-6 sm:px-8">
                <h2 class="mb-3 text-sm font-semibold tracking-wide text-gray-200">Course preview</h2>
                <div wire:ignore class="overflow-hidden rounded-xl border border-gray-700 shadow-lg">
                    <video id="course-promo-video" playsinline controls crossorigin class="aspect-video w-full">
                        <source src="{{ $course->promo_video_url }}" type="video/mp4" />
                    </video>
                </div>
            </div>
        @endif

        <div class="grid gap-8 p-6 sm:p-8 lg:grid-cols-3">
            <div class="space-y-6 lg:col-span-2">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">About this course</h2>
                    <p class="mt-2 whitespace-pre-line text-sm leading-6 text-gray-700">
                        {{ $course->description ?: 'No description available.' }}
                    </p>
                </div>

                @if ($course->target_audience)
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">Target audience</h2>
                        <p class="mt-2 whitespace-pre-line text-sm leading-6 text-gray-700">{{ $course->target_audience }}</p>
                    </div>
                @endif
            </div>

            <aside class="space-y-3 rounded-xl border border-gray-200 bg-gray-50 p-4">
                <h2 class="text-base font-semibold text-gray-900">Course overview</h2>
                <p class="text-sm text-gray-600">Total duration (published lessons): {{ $totalDurationMinutes }} min</p>
                <p class="text-sm text-gray-600">Published lessons: {{ $course->published_lessons_count }}</p>
                <p class="text-sm text-gray-600">Students enrolled: {{ $course->enrollments_count }}</p>
            </aside>
        </div>
    </div>

    @if ($course->instructor)
        <div class="mt-8 overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-lg font-semibold text-gray-900">Instructor</h2>
            <div class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-start">
                @if ($course->instructor->avatar)
                    <img src="{{ $course->instructor->avatar }}" alt="" class="h-20 w-20 rounded-full object-cover" />
                @endif
                <div class="flex-1 space-y-2">
                    <p class="text-base font-semibold text-gray-900">{{ $course->instructor->name }}</p>
                    @if ($course->instructor->bio)
                        <p class="text-sm text-gray-600">{{ $course->instructor->bio }}</p>
                    @endif
                    @if ($course->instructor->website)
                        <a href="{{ $course->instructor->website }}" target="_blank" rel="noopener" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">
                            Instructor profile / website
                        </a>
                    @endif
                </div>
            </div>

            @if ($this->instructorOtherCourses->isNotEmpty())
                <h3 class="mt-8 text-sm font-semibold uppercase tracking-wide text-gray-500">More courses by this instructor</h3>
                <ul class="mt-3 divide-y divide-gray-100 rounded-lg border border-gray-100">
                    @foreach ($this->instructorOtherCourses as $other)
                        <li class="flex items-center justify-between gap-4 px-4 py-3">
                            <div>
                                <a href="{{ route('courses.show', $other) }}" class="font-medium text-gray-900 hover:text-indigo-600">{{ $other->title }}</a>
                                <p class="text-xs text-gray-500">{{ $other->published_lessons_count }} lessons · {{ $other->enrollments_count }} students</p>
                            </div>
                            <a href="{{ route('courses.show', $other) }}" class="shrink-0 text-sm text-indigo-600 hover:text-indigo-500">View</a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    @endif

    <div class="mt-8 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 px-6 py-4">
            <h2 class="text-lg font-semibold text-gray-900">Lessons</h2>
        </div>

        @if ($lessonsRows->isEmpty())
            <div class="px-6 py-8 text-sm text-gray-600">No lessons available yet.</div>
        @else
            <ul class="divide-y divide-gray-200">
                @foreach ($lessonsRows as $lesson)
                    <li class="flex items-center justify-between gap-4 px-6 py-4">
                        <div class="min-w-0 flex-1">
                            @if ($lesson['row_kind'] === 'unlocked' || $lesson['row_kind'] === 'completed')
                                <a href="{{ route('courses.lessons.show', [$course, $lesson['slug']]) }}" class="text-sm font-semibold text-indigo-700 hover:text-indigo-600">
                                    {{ $lesson['title'] }}
                                </a>
                            @else
                                <span class="text-sm font-semibold text-gray-900">{{ $lesson['title'] }}</span>
                            @endif
                            <p class="mt-1 text-xs text-gray-500">{{ $lesson['duration'] }} min</p>
                        </div>

                        <div class="flex shrink-0 items-center gap-2">
                            @if ($lesson['row_kind'] === 'completed')
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-emerald-100 text-emerald-700" title="Completed">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                </span>
                            @elseif ($lesson['row_kind'] === 'unpublished_locked')
                                <span class="inline-flex items-center rounded-full bg-gray-100 px-2 py-1 text-xs font-medium text-gray-600">Draft</span>
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-amber-100 text-amber-800" title="Locked">
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
                                </span>
                            @elseif ($lesson['row_kind'] === 'locked')
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-amber-100 text-amber-800" title="Locked">
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
                                </span>
                            @else
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-emerald-50 text-emerald-700" title="Unlocked">
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/><path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/></svg>
                                </span>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</section>

@if (filled($course->promo_video_url))
    @push('scripts')
        <script>
            (function () {
                let player = null;
                function bootCoursePromoPlyr() {
                    const el = document.getElementById('course-promo-video');
                    if (!el || !window.Plyr) return;
                    if (player) {
                        player.destroy();
                        player = null;
                    }
                    player = new window.Plyr(el, {
                        controls: [
                            'play-large',
                            'play',
                            'progress',
                            'current-time',
                            'duration',
                            'mute',
                            'volume',
                            'captions',
                            'settings',
                            'pip',
                            'airplay',
                            'fullscreen',
                        ],
                    });
                }
                document.addEventListener('DOMContentLoaded', bootCoursePromoPlyr);
                document.addEventListener('livewire:navigated', bootCoursePromoPlyr);
            })();
        </script>
    @endpush
@endif
