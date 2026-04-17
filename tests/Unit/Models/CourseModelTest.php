<?php

use App\Models\Category;
use App\Models\Course;
use App\Models\Instructor;
use App\Models\Lesson;
use App\Models\Level;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('belongs to a category, level, and instructor', function () {
    $course = Course::factory()->create();

    expect($course->category)->toBeInstanceOf(Category::class)
        ->and($course->level)->toBeInstanceOf(Level::class)
        ->and($course->instructor)->toBeInstanceOf(Instructor::class);
});

it('has many lessons ordered by the order column', function () {
    $course = Course::factory()->create();
    Lesson::factory()->create(['course_id' => $course->id, 'order' => 2]);
    Lesson::factory()->create(['course_id' => $course->id, 'order' => 1]);

    $orders = $course->lessons()->pluck('order')->all();

    expect($orders)->toBe([1, 2]);
});

it('computes total duration from its lessons', function () {
    $course = Course::factory()->create();
    Lesson::factory()->create(['course_id' => $course->id, 'duration' => 10, 'is_published' => true]);
    Lesson::factory()->create(['course_id' => $course->id, 'duration' => 5, 'is_published' => true]);

    $course->load('lessons');

    expect($course->totalDurationMinutes())->toBe(15);
});

it('scopes published courses correctly', function () {
    Course::factory()->published()->create();
    Course::factory()->draft()->create();

    expect(Course::query()->published()->count())->toBe(1);
});

it('scopes featured courses correctly', function () {
    Course::factory()->create(['is_featured' => false]);
    Course::factory()->featured()->create();

    expect(Course::query()->featured()->count())->toBe(1);
});
