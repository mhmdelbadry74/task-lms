<?php

declare(strict_types=1);

namespace App\Livewire\Dashboard;

use App\Models\Certificate;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class StudentDashboard extends Component
{
    public Collection $enrolledCourses;

    public ?string $resumeUrl = null;

    public int $totalLessonsCompleted = 0;

    public int $totalCoursesEnrolled = 0;

    public int $totalWatchMinutes = 0;

    public Collection $certificates;

    public function mount(): void
    {
        $user = Auth::user();
        abort_unless($user !== null, 403);

        $enrollmentRows = Enrollment::query()
            ->where('user_id', $user->getKey())
            ->whereHas('course', fn ($q) => $q->published())
            ->with([
                'course' => fn ($q) => $q->select(['id', 'title', 'slug', 'instructor_id', 'category_id', 'level_id'])
                    ->withCount([
                        'lessons as published_lessons_count' => fn (Builder $l): Builder => $l->published(),
                    ]),
            ])
            ->latest('enrolled_at')
            ->get();

        $this->totalCoursesEnrolled = $enrollmentRows->count();

        $this->certificates = Certificate::query()
            ->where('user_id', $user->getKey())
            ->with(['course:id,title,slug'])
            ->latest('issued_at')
            ->get();

        $this->enrolledCourses = $enrollmentRows->map(function (Enrollment $enrollment) use ($user): array {
            $course = $enrollment->course;
            $publishedTotal = (int) ($course->published_lessons_count ?? 0);

            $completedForCourse = LessonProgress::query()
                ->where('user_id', $user->getKey())
                ->whereNotNull('completed_at')
                ->whereIn('lesson_id', Lesson::query()
                    ->where('course_id', $course->getKey())
                    ->published()
                    ->pluck('id'))
                ->count();

            $percent = $publishedTotal > 0
                ? (int) round(($completedForCourse / $publishedTotal) * 100)
                : 0;

            return [
                'course' => $course,
                'percent' => $percent,
                'completed' => $completedForCourse,
                'total' => $publishedTotal,
            ];
        });

        $this->totalLessonsCompleted = LessonProgress::query()
            ->where('user_id', $user->getKey())
            ->whereNotNull('completed_at')
            ->count();

        $this->totalWatchMinutes = (int) LessonProgress::query()
            ->where('user_id', $user->getKey())
            ->sum('watch_time');

        $this->resumeUrl = $this->resolveResumeUrl($user->getKey());
    }

    protected function resolveResumeUrl(int $userId): ?string
    {
        $enrollments = Enrollment::query()
            ->where('user_id', $userId)
            ->whereHas('course', fn ($q) => $q->published())
            ->with(['course.lessons' => fn ($q) => $q->published()->orderBy('order')])
            ->latest('enrolled_at')
            ->get();

        foreach ($enrollments as $enrollment) {
            $course = $enrollment->course;
            foreach ($course->lessons as $lesson) {
                $complete = LessonProgress::query()
                    ->where('user_id', $userId)
                    ->where('lesson_id', $lesson->getKey())
                    ->whereNotNull('completed_at')
                    ->exists();

                if (! $complete) {
                    return route('courses.lessons.show', [
                        'course' => $course,
                        'lesson' => $lesson,
                    ]);
                }
            }
        }

        return null;
    }

    public function render(): View
    {
        return view('livewire.dashboard.student-dashboard');
    }
}
