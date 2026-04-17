<?php

use App\Livewire\Courses\CourseEnrollment;
use App\Livewire\Courses\CourseIndex;
use App\Livewire\Courses\CourseShow;
use App\Livewire\Courses\EnrollmentCheckout;
use App\Livewire\Courses\LessonMarkComplete;
use App\Livewire\Courses\LessonPlayer;
use App\Livewire\Dashboard\StudentDashboard;
use App\Models\Category;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\Level;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->category = Category::factory()->create();
    $this->level = Level::factory()->create(['name' => 'Beginner']);
});

describe('Course listing', function () {
    it('displays all published courses on the listing page', function () {
        Course::factory()->count(2)->published()->create([
            'category_id' => $this->category->id,
            'level_id' => $this->level->id,
        ]);
        Course::factory()->draft()->create([
            'category_id' => $this->category->id,
            'level_id' => $this->level->id,
        ]);

        Livewire::test(CourseIndex::class)
            ->assertSee(Course::query()->published()->first()->title);
    });

    it('filters courses by category', function () {
        $otherCategory = Category::factory()->create();
        $visible = Course::factory()->published()->create([
            'category_id' => $this->category->id,
            'level_id' => $this->level->id,
        ]);
        Course::factory()->published()->create([
            'category_id' => $otherCategory->id,
            'level_id' => $this->level->id,
        ]);

        Livewire::test(CourseIndex::class)
            ->set('category_id', (string) $this->category->id)
            ->assertSee($visible->title);
    });

    it('filters courses by difficulty level', function () {
        $otherLevel = Level::factory()->create();
        $visible = Course::factory()->published()->create([
            'category_id' => $this->category->id,
            'level_id' => $this->level->id,
        ]);
        Course::factory()->published()->create([
            'category_id' => $this->category->id,
            'level_id' => $otherLevel->id,
        ]);

        Livewire::test(CourseIndex::class)
            ->set('level_id', (string) $this->level->id)
            ->assertSee($visible->title);
    });

    it('returns correct results when searching by title', function () {
        Course::factory()->published()->create([
            'title' => 'Unique Astrophysics Course',
            'category_id' => $this->category->id,
            'level_id' => $this->level->id,
        ]);
        Course::factory()->published()->create([
            'title' => 'Cooking basics',
            'category_id' => $this->category->id,
            'level_id' => $this->level->id,
        ]);

        Livewire::test(CourseIndex::class)
            ->set('search', 'Astrophysics')
            ->assertSee('Unique Astrophysics Course')
            ->assertDontSee('Cooking basics');
    });

    it('sorts courses by highest rating', function () {
        Course::factory()->published()->create([
            'title' => 'Low rated',
            'rating' => 1.0,
            'category_id' => $this->category->id,
            'level_id' => $this->level->id,
        ]);
        Course::factory()->published()->create([
            'title' => 'High rated',
            'rating' => 5.0,
            'category_id' => $this->category->id,
            'level_id' => $this->level->id,
        ]);

        Livewire::test(CourseIndex::class)
            ->set('sort', 'highest_rated')
            ->assertSeeInOrder(['High rated', 'Low rated']);
    });

    it('preserves filter state in the URL', function () {
        Livewire::withQueryParams(['q' => 'hello', 'category_id' => '3', 'sort' => 'most_enrolled'])
            ->test(CourseIndex::class)
            ->assertSet('search', 'hello')
            ->assertSet('category_id', '3')
            ->assertSet('sort', 'most_enrolled');
    });
});

describe('Course detail and enrollment', function () {
    it('shows an enroll button to a guest on the course detail page', function () {
        $course = Course::factory()->published()->create([
            'category_id' => $this->category->id,
            'level_id' => $this->level->id,
        ]);

        Livewire::test(CourseShow::class, ['course' => $course])
            ->assertSee('Enroll Now');
    });

    it('enrolls an authenticated student in a course after mock checkout', function () {
        $user = User::factory()->create();
        $course = Course::factory()->published()->create([
            'category_id' => $this->category->id,
            'level_id' => $this->level->id,
        ]);

        Livewire::actingAs($user)
            ->test(EnrollmentCheckout::class, ['course' => $course])
            ->set('cardholder', 'Test Student')
            ->call('completeMockPayment');

        expect(Enrollment::query()->where('user_id', $user->id)->where('course_id', $course->id)->count())->toBe(1);
    });

    it('does not create a duplicate enrollment', function () {
        $user = User::factory()->create();
        $course = Course::factory()->published()->create([
            'category_id' => $this->category->id,
            'level_id' => $this->level->id,
        ]);

        Enrollment::factory()->create([
            'user_id' => $user->id,
            'course_id' => $course->id,
        ]);

        Livewire::actingAs($user)
            ->test(EnrollmentCheckout::class, ['course' => $course])
            ->assertRedirect(route('courses.show', $course));

        expect(Enrollment::query()->where('user_id', $user->id)->where('course_id', $course->id)->count())->toBe(1);
    });

    it('shows enrolled state after mock checkout', function () {
        $user = User::factory()->create();
        $course = Course::factory()->published()->create([
            'category_id' => $this->category->id,
            'level_id' => $this->level->id,
        ]);

        Livewire::actingAs($user)
            ->test(EnrollmentCheckout::class, ['course' => $course])
            ->set('cardholder', 'Test Student')
            ->call('completeMockPayment');

        Livewire::actingAs($user)
            ->test(CourseShow::class, ['course' => $course->fresh()])
            ->assertSee('You are Enrolled');
    });

    it('redirects a guest from enroll to login with checkout as intended url', function () {
        $course = Course::factory()->published()->create([
            'category_id' => $this->category->id,
            'level_id' => $this->level->id,
        ]);

        Livewire::test(CourseEnrollment::class, ['course' => $course])
            ->call('enroll')
            ->assertRedirect(route('login'));

        expect(session('url.intended'))->toBe(route('courses.enroll.checkout', $course));
    });

    it('sends authenticated users from enroll to the mock checkout page', function () {
        $user = User::factory()->create();
        $course = Course::factory()->published()->create([
            'category_id' => $this->category->id,
            'level_id' => $this->level->id,
        ]);

        Livewire::actingAs($user)
            ->test(CourseEnrollment::class, ['course' => $course])
            ->call('enroll')
            ->assertRedirect(route('courses.enroll.checkout', $course, absolute: false));
    });

    it('shows the enrollment reminder banner after a lesson redirect', function () {
        $user = User::factory()->create();
        $course = Course::factory()->published()->create([
            'category_id' => $this->category->id,
            'level_id' => $this->level->id,
        ]);

        session()->flash('status', 'enrollment-required');

        $this->actingAs($user)
            ->get(route('courses.show', $course))
            ->assertOk()
            ->assertSee('Enroll in this course to watch lessons', escape: false);
    });
});

describe('Lessons and progress', function () {
    it('redirects a guest attempting to access a lesson', function () {
        $course = Course::factory()->published()->create([
            'category_id' => $this->category->id,
            'level_id' => $this->level->id,
        ]);
        $lesson = Lesson::factory()->create(['course_id' => $course->id]);

        $this->get(route('courses.lessons.show', [$course, $lesson]))
            ->assertRedirect(route('login'));
    });

    it('redirects an unenrolled student attempting to access a lesson', function () {
        $user = User::factory()->create();
        $course = Course::factory()->published()->create([
            'category_id' => $this->category->id,
            'level_id' => $this->level->id,
        ]);
        $lesson = Lesson::factory()->create(['course_id' => $course->id]);

        $this->actingAs($user)
            ->get(route('courses.lessons.show', [$course, $lesson]))
            ->assertRedirect(route('courses.show', $course));
    });

    it('allows an enrolled student to access a lesson', function () {
        $user = User::factory()->create();
        $course = Course::factory()->published()->create([
            'category_id' => $this->category->id,
            'level_id' => $this->level->id,
        ]);
        $lesson = Lesson::factory()->create(['course_id' => $course->id]);
        Enrollment::factory()->create(['user_id' => $user->id, 'course_id' => $course->id]);

        $this->actingAs($user)
            ->get(route('courses.lessons.show', [$course, $lesson]))
            ->assertOk();
    });

    it('marks a lesson as complete for the authenticated student', function () {
        $user = User::factory()->create();
        $course = Course::factory()->published()->create([
            'category_id' => $this->category->id,
            'level_id' => $this->level->id,
        ]);
        $lesson = Lesson::factory()->create(['course_id' => $course->id]);
        Enrollment::factory()->create(['user_id' => $user->id, 'course_id' => $course->id]);

        Livewire::actingAs($user)
            ->test(LessonMarkComplete::class, ['course' => $course, 'lesson' => $lesson])
            ->call('markComplete');

        expect(LessonProgress::query()->where('user_id', $user->id)->where('lesson_id', $lesson->id)->whereNotNull('completed_at')->exists())->toBeTrue();
    });

    it('shows the correct completion count after marking lessons complete', function () {
        $user = User::factory()->create();
        $course = Course::factory()->published()->create([
            'category_id' => $this->category->id,
            'level_id' => $this->level->id,
        ]);
        $a = Lesson::factory()->create(['course_id' => $course->id, 'is_published' => true, 'order' => 1]);
        Lesson::factory()->create(['course_id' => $course->id, 'is_published' => true, 'order' => 2]);
        Enrollment::factory()->create(['user_id' => $user->id, 'course_id' => $course->id]);

        Livewire::actingAs($user)
            ->test(LessonMarkComplete::class, ['course' => $course, 'lesson' => $a])
            ->call('markComplete');

        Livewire::actingAs($user)
            ->test(LessonPlayer::class, ['course' => $course, 'lesson' => $a])
            ->assertSet('publishedLessonCompleted', 1);
    });

    it('calculates course progress percentage correctly', function () {
        $user = User::factory()->create();
        $course = Course::factory()->published()->create([
            'category_id' => $this->category->id,
            'level_id' => $this->level->id,
        ]);
        $l1 = Lesson::factory()->create(['course_id' => $course->id, 'is_published' => true, 'order' => 1]);
        Lesson::factory()->create(['course_id' => $course->id, 'is_published' => true, 'order' => 2]);
        Enrollment::factory()->create(['user_id' => $user->id, 'course_id' => $course->id]);

        LessonProgress::factory()->create([
            'user_id' => $user->id,
            'lesson_id' => $l1->id,
            'completed_at' => now(),
        ]);

        Livewire::actingAs($user)
            ->test(LessonPlayer::class, ['course' => $course, 'lesson' => $l1])
            ->assertViewHas('progressPercent', 50);
    });

    it('resolves a lesson slug within the course when the same slug exists on another course', function () {
        $user = User::factory()->create();
        $courseA = Course::factory()->published()->create([
            'category_id' => $this->category->id,
            'level_id' => $this->level->id,
            'slug' => 'course-alpha',
        ]);
        $courseB = Course::factory()->published()->create([
            'category_id' => $this->category->id,
            'level_id' => $this->level->id,
            'slug' => 'course-bravo',
        ]);
        Lesson::factory()->create([
            'course_id' => $courseA->id,
            'slug' => 'shared-lesson-slug',
            'is_published' => true,
            'title' => 'Lesson on course A',
        ]);
        $lessonOnB = Lesson::factory()->create([
            'course_id' => $courseB->id,
            'slug' => 'shared-lesson-slug',
            'is_published' => true,
            'title' => 'Lesson on course B',
        ]);

        Enrollment::factory()->create(['user_id' => $user->id, 'course_id' => $courseB->id]);

        $this->actingAs($user)
            ->get(route('courses.lessons.show', ['course' => $courseB, 'lesson' => $lessonOnB]))
            ->assertOk()
            ->assertSee('Lesson on course B', escape: false);
    });
});

describe('Student dashboard', function () {
    it('shows enrolled courses on the student dashboard', function () {
        $user = User::factory()->create();
        $course = Course::factory()->published()->create([
            'category_id' => $this->category->id,
            'level_id' => $this->level->id,
        ]);
        Enrollment::factory()->create(['user_id' => $user->id, 'course_id' => $course->id]);

        Livewire::actingAs($user)
            ->test(StudentDashboard::class)
            ->assertSee($course->title);
    });

    it('shows the correct resume lesson link on the dashboard', function () {
        $user = User::factory()->create();
        $course = Course::factory()->published()->create([
            'category_id' => $this->category->id,
            'level_id' => $this->level->id,
        ]);
        Lesson::factory()->create(['course_id' => $course->id, 'is_published' => true, 'order' => 1]);
        Enrollment::factory()->create(['user_id' => $user->id, 'course_id' => $course->id]);

        Livewire::actingAs($user)
            ->test(StudentDashboard::class)
            ->assertSee('Resume lesson');
    });

    it('displays accurate overall stats on the dashboard', function () {
        $user = User::factory()->create();
        $course = Course::factory()->published()->create([
            'category_id' => $this->category->id,
            'level_id' => $this->level->id,
        ]);
        $lesson = Lesson::factory()->create(['course_id' => $course->id]);
        Enrollment::factory()->create(['user_id' => $user->id, 'course_id' => $course->id]);
        LessonProgress::factory()->create([
            'user_id' => $user->id,
            'lesson_id' => $lesson->id,
            'completed_at' => now(),
            'watch_time' => 60,
        ]);

        Livewire::actingAs($user)
            ->test(StudentDashboard::class)
            ->assertSet('totalLessonsCompleted', 1)
            ->assertSet('totalCoursesEnrolled', 1)
            ->assertSet('totalWatchMinutes', 60);
    });
});
