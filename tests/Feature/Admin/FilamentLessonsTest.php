<?php

use App\Filament\Resources\Lessons\LessonResource;
use App\Models\Course;
use App\Models\Lesson;
use App\Support\SampleVideoUrls;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('lists all lessons in the admin panel', function () {
    $lesson = Lesson::factory()->create(['title' => 'Visible Lesson Title']);

    $this->actingAs(makeFilamentAdmin())
        ->get(LessonResource::getUrl('index'))
        ->assertOk()
        ->assertSee('Visible Lesson Title');
});

it('allows an admin to open the create lesson page', function () {
    $this->actingAs(makeFilamentAdmin())
        ->get(LessonResource::getUrl('create'))
        ->assertOk();
});

it('creates a lesson with valid data', function () {
    $course = Course::factory()->published()->create();

    $lesson = Lesson::query()->create([
        'course_id' => $course->id,
        'title' => 'Admin Created Lesson',
        'slug' => 'admin-created-lesson',
        'video_url' => SampleVideoUrls::forIndex(0),
        'duration' => 12,
        'order' => 1,
        'is_published' => true,
    ]);

    expect($lesson->exists)->toBeTrue()
        ->and($lesson->title)->toBe('Admin Created Lesson');
});

it('updates a lesson and persists changes', function () {
    $lesson = Lesson::factory()->create(['title' => 'Before']);

    $lesson->update(['title' => 'After']);

    expect($lesson->fresh()->title)->toBe('After');
});

it('soft-deletes a lesson and hides it from the default listing', function () {
    $lesson = Lesson::factory()->create();

    $lesson->delete();

    expect(Lesson::query()->whereKey($lesson->id)->exists())->toBeFalse()
        ->and(Lesson::onlyTrashed()->whereKey($lesson->id)->exists())->toBeTrue();
});

it('restores a soft-deleted lesson', function () {
    $lesson = Lesson::factory()->create();
    $lesson->delete();

    $lesson->restore();

    expect(Lesson::query()->whereKey($lesson->id)->exists())->toBeTrue();
});

it('allows an admin to open the edit lesson page', function () {
    $lesson = Lesson::factory()->create();

    $this->actingAs(makeFilamentAdmin())
        ->get(LessonResource::getUrl('edit', ['record' => $lesson]))
        ->assertOk();
});
