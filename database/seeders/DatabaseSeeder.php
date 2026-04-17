<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Instructor;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\Level;
use App\Models\User;
use App\Support\SampleVideoUrls;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_admin' => true,
            ],
        );

        $categories = Category::factory(10)->create();
        $levels = Level::factory(4)->create();
        $instructors = Instructor::factory(6)->create();
        $courses = Course::factory(8)->create([
            'category_id' => fn () => $categories->random()->id,
            'level_id' => fn () => $levels->random()->id,
            'instructor_id' => fn () => $instructors->random()->id,
        ]);

        $courses->each(function (Course $course): void {
            $lessons = Lesson::factory(rand(5, 12))->create([
                'course_id' => $course->id,
            ]);
            $lessons->each(function (Lesson $lesson, int $index): void {
                $lesson->forceFill([
                    'video_url' => SampleVideoUrls::forIndex((int) $lesson->getKey() + $index),
                ])->save();
            });
        });

        $students = User::factory(19)->create();

        $documentedStudent = User::query()->firstOrCreate(
            ['email' => 'student@test.com'],
            [
                'name' => 'Test Student',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_admin' => false,
            ],
        );

        $students = $students->push($documentedStudent);

        $students->each(function (User $student) use ($courses): void {
            $enrolledCourses = $courses->random(rand(2, 5));

            foreach ($enrolledCourses as $course) {
                Enrollment::query()->firstOrCreate(
                    [
                        'user_id' => $student->id,
                        'course_id' => $course->id,
                    ],
                    [
                        'enrolled_at' => now(),
                    ],
                );

                foreach ($course->lessons as $lesson) {
                    if (rand(0, 1)) {
                        LessonProgress::query()->updateOrCreate(
                            [
                                'user_id' => $student->id,
                                'lesson_id' => $lesson->id,
                            ],
                            [
                                'completed_at' => now()->subDays(rand(0, 10)),
                                'watch_time' => rand(100, 1000),
                            ],
                        );
                    }
                }
            }
        });
    }
}
