<div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
    @if ($issuedCertificateUuid)
        <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-900 shadow-sm">
            <p class="font-semibold">Course completed — your certificate is ready.</p>
            <a
                href="{{ route('certificates.show', ['certificate' => $issuedCertificateUuid]) }}"
                class="mt-2 inline-flex font-medium text-emerald-800 underline hover:text-emerald-950"
                target="_blank"
                rel="noopener"
            >
                View certificate
            </a>
        </div>
    @endif

    <div class="mb-4 text-sm text-gray-500">
        <a href="{{ route('courses.show', $course) }}" class="font-medium text-indigo-600 hover:text-indigo-500">{{ $course->title }}</a>
        <span class="mx-2">/</span>
        <span class="text-gray-700">{{ $lesson->title }}</span>
    </div>

    <div class="grid gap-8 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <div wire:ignore class="overflow-hidden rounded-xl border border-gray-200 bg-black shadow-sm">
                <video id="lesson-player-video" playsinline controls crossorigin class="aspect-video w-full">
                    <source src="{{ $lesson->video_url }}" type="video/mp4" />
                </video>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">{{ $lesson->title }}</h1>
                        <p class="mt-1 text-sm text-gray-500">{{ $lesson->duration }} minutes</p>
                    </div>
                    <livewire:courses.lesson-mark-complete
                        :course="$course"
                        :lesson="$lesson"
                        wire:key="lesson-complete-{{ $lesson->id }}"
                    />
                </div>

                @if ($lesson->learnings)
                    <div class="prose prose-sm mt-6 max-w-none text-gray-700">
                        <h2 class="text-base font-semibold text-gray-900">What you will learn</h2>
                        <p class="mt-2 whitespace-pre-line">{{ $lesson->learnings }}</p>
                    </div>
                @endif

                <div class="mt-6">
                    <div class="flex items-center justify-between text-sm text-gray-600">
                        <span>{{ $publishedLessonCompleted }} of {{ $publishedLessonTotal }} lessons completed</span>
                        <span>{{ $progressPercent }}%</span>
                    </div>
                    <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-gray-200">
                        <div class="h-full rounded-full bg-indigo-600 transition-all" style="width: {{ $progressPercent }}%"></div>
                    </div>
                </div>

                <div class="mt-8 flex flex-wrap gap-3">
                    @if ($previousLesson)
                        <a
                            href="{{ route('courses.lessons.show', [$course, $previousLesson]) }}"
                            class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                        >
                            Previous lesson
                        </a>
                    @endif
                    @if ($nextLesson)
                        <a
                            href="{{ route('courses.lessons.show', [$course, $nextLesson]) }}"
                            class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500"
                        >
                            Next lesson
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <aside class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-500">Lessons</h2>
            <ul class="mt-3 max-h-[70vh] space-y-1 overflow-y-auto">
                @foreach ($sidebarLessons as $item)
                    @php
                        $active = $item->is($lesson);
                        $done = (bool) ($completedByLessonId[$item->id] ?? $completedByLessonId[(string) $item->id] ?? false);
                    @endphp
                    <li>
                        <a
                            href="{{ route('courses.lessons.show', [$course, $item]) }}"
                            @class([
                                'flex items-center gap-2 rounded-lg px-3 py-2 text-sm',
                                'bg-indigo-50 font-semibold text-indigo-900 ring-1 ring-indigo-100' => $active,
                                'text-gray-700 hover:bg-gray-50' => ! $active,
                            ])
                        >
                            @if ($done)
                                <span class="text-emerald-600" title="Completed">&#10003;</span>
                            @else
                                <span class="text-gray-300">&#9675;</span>
                            @endif
                            <span class="truncate">{{ $item->title }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </aside>
    </div>
</div>

@push('scripts')
    <script>
        (function () {
            let player = null;
            function bootPlyr() {
                const el = document.getElementById('lesson-player-video');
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
            document.addEventListener('DOMContentLoaded', bootPlyr);
            document.addEventListener('livewire:navigated', bootPlyr);
        })();
    </script>
@endpush
