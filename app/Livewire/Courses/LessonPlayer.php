<?php

declare(strict_types=1);

namespace App\Livewire\Courses;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonProgress;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;

#[Layout('layouts.student')]
class LessonPlayer extends Component
{
    public Course $course;

    public Lesson $lesson;

    public string $pageTitle = 'Lesson';

    /** @var Collection<int, Lesson> */
    public Collection $sidebarLessons;

    public ?Lesson $previousLesson = null;

    public ?Lesson $nextLesson = null;

    public int $publishedLessonTotal = 0;

    public int $publishedLessonCompleted = 0;

    /** @var array<int, bool> */
    public array $completedByLessonId = [];

    public ?string $issuedCertificateUuid = null;

    public function mount(Course $course, Lesson $lesson): void
    {
        abort_unless($lesson->course_id === $course->id, 404);

        $this->course = $course->loadMissing([
            'category:id,name',
            'level:id,name',
        ]);

        $this->lesson = $lesson;

        $user = Auth::user();
        abort_unless($user !== null, 403);

        $isAdmin = (bool) $user->is_admin;

        $isEnrolled = $course->enrollments()
            ->where('user_id', $user->getKey())
            ->exists();

        if (! $isEnrolled) {
            session()->flash('status', 'enrollment-required');

            $this->redirect(route('courses.show', $course), navigate: true);
        }

        if (! $lesson->is_published && ! $isAdmin) {
            $this->redirect(route('courses.show', $course), navigate: true);
        }

        $this->sidebarLessons = $this->loadSidebarLessons($isAdmin);
        $this->hydrateNavigationTargets($isAdmin);
        $this->hydrateProgress($user->getKey(), $isAdmin);

        $this->issuedCertificateUuid = Certificate::query()
            ->where('user_id', $user->getKey())
            ->where('course_id', $this->course->getKey())
            ->value('uuid');

        $this->pageTitle = $lesson->title.' · '.$course->title;
    }

    #[On('certificate-issued')]
    public function onCertificateIssued(string $uuid): void
    {
        $this->issuedCertificateUuid = $uuid;
    }

    #[On('lesson-progress-updated')]
    public function refreshAfterLessonProgress(): void
    {
        $user = Auth::user();
        if ($user === null) {
            return;
        }

        $isAdmin = (bool) $user->is_admin;

        $this->hydrateProgress($user->getKey(), $isAdmin);
        $this->hydrateNavigationTargets($isAdmin);
    }

    protected function loadSidebarLessons(bool $isAdmin): Collection
    {
        return Lesson::query()
            ->where('course_id', $this->course->getKey())
            ->when(! $isAdmin, fn (Builder $q): Builder => $q->published())
            ->orderBy('order')
            ->get();
    }

    protected function hydrateNavigationTargets(bool $isAdmin): void
    {
        $ordered = Lesson::query()
            ->where('course_id', $this->course->getKey())
            ->when(! $isAdmin, fn (Builder $q): Builder => $q->published())
            ->orderBy('order')
            ->get();

        $idx = $ordered->search(fn (Lesson $l): bool => (int) $l->getKey() === (int) $this->lesson->getKey());

        if ($idx === false) {
            $this->previousLesson = null;
            $this->nextLesson = null;

            return;
        }

        $this->previousLesson = $idx > 0 ? $ordered->get($idx - 1) : null;
        $this->nextLesson = $idx < $ordered->count() - 1 ? $ordered->get($idx + 1) : null;
    }

    protected function hydrateProgress(int $userId, bool $isAdmin): void
    {
        $publishedIds = Lesson::query()
            ->where('course_id', $this->course->getKey())
            ->published()
            ->pluck('id')
            ->all();

        $this->publishedLessonTotal = count($publishedIds);

        $completedRows = LessonProgress::query()
            ->where('user_id', $userId)
            ->whereIn('lesson_id', $publishedIds)
            ->whereNotNull('completed_at')
            ->pluck('lesson_id')
            ->all();

        $this->publishedLessonCompleted = count(array_unique($completedRows));

        $sidebarIds = $this->sidebarLessons->pluck('id')->all();

        $completedIds = LessonProgress::query()
            ->where('user_id', $userId)
            ->whereIn('lesson_id', $sidebarIds)
            ->whereNotNull('completed_at')
            ->pluck('lesson_id')
            ->map(fn ($id): int => (int) $id)
            ->all();

        $this->completedByLessonId = array_fill_keys($completedIds, true);
    }

    public function render(): View
    {
        $progressPercent = $this->publishedLessonTotal > 0
            ? (int) round(($this->publishedLessonCompleted / $this->publishedLessonTotal) * 100)
            : 0;

        return view('livewire.courses.lesson-player', [
            'progressPercent' => $progressPercent,
        ]);
    }
}
