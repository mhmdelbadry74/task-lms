<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\User;
use Illuminate\Support\Str;

final class CourseCertificateIssuer
{
    /**
     * When the learner has completed every published lesson and is enrolled,
     * create a certificate once (idempotent).
     */
    public function tryIssue(User $user, Course $course): ?Certificate
    {
        if (! $course->is_published) {
            return null;
        }

        $enrolled = Enrollment::query()
            ->where('user_id', $user->getKey())
            ->where('course_id', $course->getKey())
            ->exists();

        if (! $enrolled) {
            return null;
        }

        $publishedLessonIds = Lesson::query()
            ->where('course_id', $course->getKey())
            ->published()
            ->pluck('id');

        $totalPublished = $publishedLessonIds->count();

        if ($totalPublished === 0) {
            return null;
        }

        $completedCount = LessonProgress::query()
            ->where('user_id', $user->getKey())
            ->whereIn('lesson_id', $publishedLessonIds->all())
            ->whereNotNull('completed_at')
            ->count();

        if ($completedCount < $totalPublished) {
            return null;
        }

        return Certificate::query()->firstOrCreate(
            [
                'user_id' => $user->getKey(),
                'course_id' => $course->getKey(),
            ],
            [
                'uuid' => (string) Str::uuid(),
                'issued_at' => now(),
            ],
        );
    }
}
