@php
    use App\Support\LevelBadge;
@endphp

<section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-2xl font-bold tracking-tight text-gray-900">Courses</h1>
        <p class="mt-2 text-sm text-gray-600">Explore and enroll in courses that match your goals.</p>
    </div>

    <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-4">
        <div class="md:col-span-2">
            <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">Search</label>
            <input
                id="course-search"
                type="text"
                wire:model.live.debounce.400ms="search"
                placeholder="Search by course title..."
                class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
            />
        </div>

        <div>
            <label for="category-filter" class="mb-1 block text-sm font-medium text-gray-700">Category</label>
            <select
                id="category-filter"
                wire:model.live="category_id"
                class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
            >
                <option value="">All categories</option>
                @foreach ($this->categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="level-filter" class="mb-1 block text-sm font-medium text-gray-700">Level</label>
            <select
                id="level-filter"
                wire:model.live="level_id"
                class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
            >
                <option value="">All levels</option>
                @foreach ($this->levels as $level)
                    <option value="{{ $level->id }}">{{ $level->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-gray-600">
            Showing {{ $courses->firstItem() ?? 0 }}-{{ $courses->lastItem() ?? 0 }} of {{ $courses->total() }} courses
        </p>

        <div class="w-full sm:w-56">
            <label for="sort-filter" class="mb-1 block text-sm font-medium text-gray-700">Sort by</label>
            <select
                id="sort-filter"
                wire:model.live="sort"
                class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
            >
                <option value="newest">Newest</option>
                <option value="highest_rated">Highest rated</option>
                <option value="most_enrolled">Most enrolled</option>
            </select>
        </div>
    </div>

    @if ($courses->isEmpty())
        <div class="rounded-xl border border-dashed border-gray-300 bg-white p-8 text-center">
            <h2 class="text-lg font-semibold text-gray-900">No courses found</h2>
            <p class="mt-2 text-sm text-gray-600">Try adjusting your search or filters.</p>
        </div>
    @else
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($courses as $course)
                <article class="flex flex-col overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                    <div class="aspect-[16/9] bg-gray-100">
                        @if ($course->thumbnail)
                            <img
                                src="{{ $course->thumbnail }}"
                                alt="{{ $course->title }}"
                                class="h-full w-full object-cover"
                            />
                        @else
                            <div class="flex h-full items-center justify-center text-sm text-gray-500">No thumbnail</div>
                        @endif
                    </div>

                    <div class="flex flex-1 flex-col space-y-3 p-4">
                        <div class="flex flex-wrap items-center gap-2 text-xs">
                            <span class="rounded-full bg-indigo-50 px-2.5 py-1 font-medium text-indigo-700">
                                {{ $course->category?->name ?? 'Uncategorized' }}
                            </span>
                            <span class="rounded-full px-2.5 py-1 font-medium {{ LevelBadge::classes($course->level?->name) }}">
                                {{ $course->level?->name ?? 'Level' }}
                            </span>
                        </div>

                        <h2 class="line-clamp-2 text-base font-semibold text-gray-900">{{ $course->title }}</h2>

                        <div class="flex items-center gap-2 text-sm text-gray-600">
                            @if ($course->instructor?->avatar)
                                <img
                                    src="{{ $course->instructor->avatar }}"
                                    alt=""
                                    class="h-8 w-8 shrink-0 rounded-full object-cover"
                                />
                            @else
                                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gray-200 text-xs font-semibold text-gray-600">
                                    {{ strtoupper(substr($course->instructor?->name ?? 'I', 0, 1)) }}
                                </div>
                            @endif
                            <span class="truncate">{{ $course->instructor?->name ?? 'Instructor' }}</span>
                        </div>

                        <div class="flex items-center gap-1 text-amber-500" aria-label="Rating {{ number_format((float) $course->rating, 1) }} out of 5">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= round((float) $course->rating))
                                    <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @else
                                    <svg class="h-4 w-4 fill-gray-200 text-gray-200" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @endif
                            @endfor
                            <span class="ms-1 text-xs text-gray-500">{{ number_format((float) $course->rating, 1) }}</span>
                        </div>

                        <p class="line-clamp-2 flex-1 text-sm text-gray-600">
                            {{ $course->description ?: 'No description available.' }}
                        </p>

                        <div class="flex flex-wrap gap-3 text-xs text-gray-500">
                            <span>{{ $course->enrollments_count }} enrolled</span>
                            <span>{{ $course->published_lessons_count }} lessons</span>
                        </div>

                        <div class="mt-auto flex flex-col gap-2">
                            @if (filled($course->promo_video_url))
                                <a
                                    href="{{ route('courses.show', $course) }}#course-preview"
                                    class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-800 transition hover:bg-gray-50"
                                >
                                    <span class="text-indigo-600" aria-hidden="true">▶</span>
                                    Watch preview
                                </a>
                            @endif
                            <a
                                href="{{ route('courses.show', $course) }}"
                                class="inline-flex w-full items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-500"
                            >
                                View course
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $courses->links() }}
        </div>
    @endif
</section>
