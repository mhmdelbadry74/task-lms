<?php

declare(strict_types=1);

namespace App\Livewire\Courses;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\LessonProgress;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;

#[Layout('layouts.student')]
class CourseShow extends Component
{
    public Course $course;

    public string $pageTitle = 'Course';

    protected bool $enrolled = false;

    /** @var list<int> */
    protected array $completedLessonIds = [];

    public function mount(Course $course): void
    {
        $this->course = $this->loadCourse($course);
        $this->pageTitle = $this->course->title;
        $this->enrolled = $this->resolveEnrollmentState();
        $this->completedLessonIds = $this->loadCompletedLessonIds();
    }

    #[On('course-enrolled')]
    public function refreshAfterEnrollment(): void
    {
        $this->course = $this->loadCourse($this->course);
        $this->enrolled = $this->resolveEnrollmentState();
        $this->completedLessonIds = $this->loadCompletedLessonIds();
    }

    #[Computed]
    public function isEnrolled(): bool
    {
        return $this->enrolled;
    }

    #[Computed]
    public function totalDuration(): int
    {
        return $this->getTotalDuration();
    }

    #[Computed]
    public function studentCertificate(): ?Certificate
    {
        if (! Auth::check()) {
            return null;
        }

        $userId = Auth::id();
        if ($userId === null) {
            return null;
        }

        return Certificate::query()
            ->where('user_id', $userId)
            ->where('course_id', $this->course->getKey())
            ->first();
    }

    /**
     * @return Collection<int, array{id:int,slug:string,title:string,duration:int,row_kind:string}>
     */
    protected function lessonsRows(): Collection
    {
        $user = Auth::user();
        $isAdmin = (bool) ($user?->is_admin ?? false);
        $lessons = $this->course->lessons;

        $visible = $lessons->filter(function ($lesson) use ($isAdmin): bool {
            if ($lesson->is_published) {
                return true;
            }

            return $isAdmin || $this->enrolled;
        })->values();

        return $visible->map(function ($lesson) use ($isAdmin): array {
            $completed = in_array((int) $lesson->id, $this->completedLessonIds, true);

            if (! $lesson->is_published) {
                return [
                    'id' => (int) $lesson->id,
                    'slug' => (string) $lesson->slug,
                    'title' => (string) $lesson->title,
                    'duration' => (int) $lesson->duration,
                    'row_kind' => 'unpublished_locked',
                ];
            }

            if ($this->enrolled || $isAdmin) {
                return [
                    'id' => (int) $lesson->id,
                    'slug' => (string) $lesson->slug,
                    'title' => (string) $lesson->title,
                    'duration' => (int) $lesson->duration,
                    'row_kind' => $completed ? 'completed' : 'unlocked',
                ];
            }

            return [
                'id' => (int) $lesson->id,
                'slug' => (string) $lesson->slug,
                'title' => (string) $lesson->title,
                'duration' => (int) $lesson->duration,
                'row_kind' => 'locked',
            ];
        });
    }

    public function getTotalDuration(): int
    {
        return (int) $this->course->lessons
            ->filter(fn ($lesson): bool => (bool) $lesson->is_published)
            ->sum('duration');
    }

    protected function resolveEnrollmentState(): bool
    {
        if (! Auth::check()) {
            return false;
        }

        $userId = Auth::id();

        if ($userId === null) {
            return false;
        }

        return (bool) $this->course->enrollments
            ->contains(fn ($enrollment): bool => (int) $enrollment->user_id === $userId);
    }

    /**
     * @return list<int>
     */
    protected function loadCompletedLessonIds(): array
    {
        if (! Auth::check() || ! $this->enrolled) {
            return [];
        }

        $lessonIds = $this->course->lessons->pluck('id')->all();

        if ($lessonIds === []) {
            return [];
        }

        return LessonProgress::query()
            ->where('user_id', Auth::id())
            ->whereIn('lesson_id', $lessonIds)
            ->whereNotNull('completed_at')
            ->pluck('lesson_id')
            ->map(fn ($id): int => (int) $id)
            ->all();
    }

    #[Computed]
    public function instructorOtherCourses(): Collection
    {
        if ($this->course->instructor_id === null) {
            return collect();
        }

        return Course::query()
            ->published()
            ->where('instructor_id', $this->course->instructor_id)
            ->whereKeyNot($this->course->getKey())
            ->select(['id', 'title', 'slug', 'thumbnail', 'rating'])
            ->withCount([
                'enrollments',
                'lessons as published_lessons_count' => fn (Builder $q): Builder => $q->published(),
            ])
            ->latest('created_at')
            ->limit(6)
            ->get();
    }

    protected function loadCourse(Course $course): Course
    {
        $userId = Auth::id();

        return Course::query()
            ->published()
            ->select([
                'id',
                'category_id',
                'level_id',
                'instructor_id',
                'title',
                'slug',
                'description',
                'target_audience',
                'rating',
                'thumbnail',
                'cover_image',
                'promo_video_url',
                'created_at',
            ])
            ->whereKey($course->getKey())
            ->with([
                'category:id,name',
                'level:id,name,color',
                'instructor:id,name,avatar,bio,website',
                'lessons' => function ($query): void {
                    $query->select(['id', 'course_id', 'title', 'slug', 'duration', 'order', 'is_published'])
                        ->orderBy('order');
                },
                'enrollments' => function ($query) use ($userId): void {
                    $query->select(['id', 'course_id', 'user_id']);

                    if ($userId !== null) {
                        $query->where('user_id', $userId);
                    } else {
                        $query->whereRaw('1 = 0');
                    }
                },
            ])
            ->withCount([
                'enrollments',
                'lessons as published_lessons_count' => fn (Builder $query): Builder => $query->published(),
            ])
            ->firstOrFail();
    }

    public function render(): View
    {
        return view('livewire.courses.course-show', [
            'lessonsRows' => $this->lessonsRows(),
            'totalDurationMinutes' => $this->getTotalDuration(),
        ]);
    }
}
