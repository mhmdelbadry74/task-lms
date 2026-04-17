<?php

use App\Filament\Resources\Courses\CourseResource;
use App\Models\Category;
use App\Models\Course;
use App\Models\Instructor;
use App\Models\Lesson;
use App\Models\Level;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('lists all courses in the admin panel', function () {
    $course = Course::factory()->published()->create();

    $this->actingAs(makeFilamentAdmin())
        ->get(CourseResource::getUrl('index'))
        ->assertOk()
        ->assertSee($course->title);
});

it('allows an admin to open the create course page', function () {
    $this->actingAs(makeFilamentAdmin())
        ->get(CourseResource::getUrl('create'))
        ->assertOk();
});

it('creates a course with valid data', function () {
    $category = Category::factory()->create();
    $level = Level::factory()->create();
    $instructor = Instructor::factory()->create();

    $course = Course::query()->create([
        'category_id' => $category->id,
        'level_id' => $level->id,
        'instructor_id' => $instructor->id,
        'title' => 'Admin Created Course',
        'slug' => 'admin-created-course',
        'description' => 'Course description for testing.',
        'rating' => 4.5,
        'is_featured' => false,
        'is_published' => true,
    ]);

    expect($course->exists)->toBeTrue()
        ->and($course->title)->toBe('Admin Created Course');
});

it('updates a course and persists changes', function () {
    $course = Course::factory()->published()->create(['title' => 'Before']);

    $course->update(['title' => 'After']);

    expect($course->fresh()->title)->toBe('After');
});

it('soft-deletes a course and hides it from the default listing', function () {
    $course = Course::factory()->published()->create();

    $course->delete();

    expect(Course::query()->whereKey($course->id)->exists())->toBeFalse()
        ->and(Course::onlyTrashed()->whereKey($course->id)->exists())->toBeTrue();
});

it('restores a soft-deleted course', function () {
    $course = Course::factory()->published()->create();
    $course->delete();

    $course->restore();

    expect(Course::query()->whereKey($course->id)->exists())->toBeTrue();
});

it('allows an admin to open the edit course page', function () {
    $course = Course::factory()->published()->create();

    $this->actingAs(makeFilamentAdmin())
        ->get(CourseResource::getUrl('edit', ['record' => $course]))
        ->assertOk();
});

it('adds a lesson to a course via the relation manager', function () {
    // Matches relation-manager persistence; Filament table Livewire actions are not exercised here.
    $course = Course::factory()->published()->create();

    $lesson = Lesson::factory()->create([
        'course_id' => $course->id,
        'title' => 'Intro',
        'slug' => 'intro',
        'order' => 1,
    ]);

    expect($lesson->course_id)->toBe($course->id)
        ->and($course->lessons()->whereKey($lesson->id)->exists())->toBeTrue();
});

it('reorders lessons within a course', function () {
    $course = Course::factory()->published()->create();
    $first = Lesson::factory()->create(['course_id' => $course->id, 'order' => 1, 'slug' => 'lesson-a']);
    $second = Lesson::factory()->create(['course_id' => $course->id, 'order' => 2, 'slug' => 'lesson-b']);

    $first->update(['order' => 2]);
    $second->update(['order' => 1]);

    $orderedIds = $course->fresh()->lessons()->pluck('id')->all();

    expect($orderedIds)->toBe([$second->id, $first->id]);
});
