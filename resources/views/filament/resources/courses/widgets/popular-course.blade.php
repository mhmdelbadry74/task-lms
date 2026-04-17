<div class="p-4 bg-white rounded-xl shadow">
    <h2 class="text-lg font-bold">🔥 Most Popular Course</h2>

    @if($course)
        <p class="mt-2 font-semibold">
            {{ $course->title }}
        </p>

        <p class="text-sm text-gray-500">
            Enrollments: {{ $course->enrollments_count }}
        </p>
    @else
        <p>No data yet</p>
    @endif
</div>
