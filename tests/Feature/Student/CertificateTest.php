<?php

use App\Livewire\Courses\LessonMarkComplete;
use App\Models\Category;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\Level;
use App\Models\User;
use App\Services\CourseCertificateIssuer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->category = Category::factory()->create();
    $this->level = Level::factory()->create(['name' => 'Beginner']);
});

it('issues a certificate when all published lessons are completed', function () {
    $user = User::factory()->create();
    $course = Course::factory()->published()->create([
        'category_id' => $this->category->id,
        'level_id' => $this->level->id,
    ]);
    $a = Lesson::factory()->create(['course_id' => $course->id, 'is_published' => true, 'order' => 1]);
    $b = Lesson::factory()->create(['course_id' => $course->id, 'is_published' => true, 'order' => 2]);
    Enrollment::factory()->create(['user_id' => $user->id, 'course_id' => $course->id]);

    Livewire::actingAs($user)
        ->test(LessonMarkComplete::class, ['course' => $course, 'lesson' => $a])
        ->call('markComplete');

    expect(Certificate::query()->where('user_id', $user->id)->where('course_id', $course->id)->count())->toBe(0);

    Livewire::actingAs($user)
        ->test(LessonMarkComplete::class, ['course' => $course, 'lesson' => $b])
        ->call('markComplete');

    expect(Certificate::query()->where('user_id', $user->id)->where('course_id', $course->id)->count())->toBe(1);
});

it('does not duplicate certificates when completion is re-saved', function () {
    $user = User::factory()->create();
    $course = Course::factory()->published()->create([
        'category_id' => $this->category->id,
        'level_id' => $this->level->id,
    ]);
    $lesson = Lesson::factory()->create(['course_id' => $course->id, 'is_published' => true]);
    Enrollment::factory()->create(['user_id' => $user->id, 'course_id' => $course->id]);

    LessonProgress::factory()->create([
        'user_id' => $user->id,
        'lesson_id' => $lesson->id,
        'completed_at' => now(),
    ]);

    app(CourseCertificateIssuer::class)->tryIssue($user, $course);
    app(CourseCertificateIssuer::class)->tryIssue($user, $course);

    expect(Certificate::query()->where('user_id', $user->id)->where('course_id', $course->id)->count())->toBe(1);
});

it('forbids viewing another users certificate', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $course = Course::factory()->published()->create([
        'category_id' => $this->category->id,
        'level_id' => $this->level->id,
    ]);
    $certificate = Certificate::factory()->create([
        'user_id' => $owner->id,
        'course_id' => $course->id,
    ]);

    $this->actingAs($other)
        ->get(route('certificates.show', $certificate))
        ->assertForbidden();
});

it('allows the owner to view their certificate', function () {
    $user = User::factory()->create();
    $course = Course::factory()->published()->create([
        'category_id' => $this->category->id,
        'level_id' => $this->level->id,
    ]);
    $certificate = Certificate::factory()->create([
        'user_id' => $user->id,
        'course_id' => $course->id,
    ]);

    $this->actingAs($user)
        ->get(route('certificates.show', $certificate))
        ->assertOk()
        ->assertSee($course->title, escape: false);
});
