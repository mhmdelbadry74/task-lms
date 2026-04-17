<?php

use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('records completion timestamp when a lesson is marked complete', function () {
    $user = User::factory()->create();
    $lesson = Lesson::factory()->create();

    LessonProgress::query()->updateOrCreate(
        ['user_id' => $user->id, 'lesson_id' => $lesson->id],
        ['completed_at' => now(), 'watch_time' => 120],
    );

    $row = LessonProgress::query()->where('user_id', $user->id)->where('lesson_id', $lesson->id)->first();

    expect($row)->not->toBeNull()
        ->and($row->completed_at)->not->toBeNull();
});

it('does not duplicate a progress record for the same user and lesson', function () {
    $user = User::factory()->create();
    $lesson = Lesson::factory()->create();

    LessonProgress::query()->updateOrCreate(
        ['user_id' => $user->id, 'lesson_id' => $lesson->id],
        ['completed_at' => now(), 'watch_time' => 10],
    );

    LessonProgress::query()->updateOrCreate(
        ['user_id' => $user->id, 'lesson_id' => $lesson->id],
        ['completed_at' => now()->addMinute(), 'watch_time' => 20],
    );

    expect(LessonProgress::query()->where('user_id', $user->id)->where('lesson_id', $lesson->id)->count())->toBe(1);
});
