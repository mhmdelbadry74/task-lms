<?php

declare(strict_types=1);

namespace App\Livewire\Courses;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Services\CourseCertificateIssuer;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class LessonMarkComplete extends Component
{
    public Course $course;

    public Lesson $lesson;

    public function boot(): void
    {
        abort_unless((int) $this->lesson->course_id === (int) $this->course->getKey(), 404);
    }

    public function markComplete(): void
    {
        $user = Auth::user();
        if ($user === null) {
            return;
        }

        LessonProgress::query()->updateOrCreate(
            [
                'user_id' => $user->getKey(),
                'lesson_id' => $this->lesson->getKey(),
            ],
            [
                'completed_at' => now(),
                'watch_time' => $this->lesson->duration,
            ],
        );

        $certificate = app(CourseCertificateIssuer::class)->tryIssue($user, $this->course);

        if ($certificate !== null && $certificate->wasRecentlyCreated) {
            $this->dispatch('certificate-issued', uuid: $certificate->uuid);
        }

        $this->dispatch('lesson-progress-updated');
    }

    public function render(): View
    {
        return view('livewire.courses.lesson-mark-complete');
    }
}
