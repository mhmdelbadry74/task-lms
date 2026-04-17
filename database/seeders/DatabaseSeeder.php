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
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $categories = Category::factory(10)->create();
        $levels = Level::factory(4)->create();
        $instructors = Instructor::factory(6)->create();
        $courses = Course::factory(8)->create([
            'category_id' => fn () => $categories->random()->id,
            'level_id' => fn () => $levels->random()->id,
            'instructor_id' => fn () => $instructors->random()->id,
        ]);

        // 5. Lessons per course
        $courses->each(function ($course) {
           Lesson::factory(rand(5, 12))->create([
                'course_id' => $course->id,
            ]);
        });

        // 6. Students
        $students = User::factory(20)->create();

        // 7. Enrollments + Progress
        $students->each(function ($student) use ($courses) {

            $enrolledCourses = $courses->random(rand(2, 5));

            foreach ($enrolledCourses as $course) {

               Enrollment::create([
                    'user_id' => $student->id,
                    'course_id' => $course->id,
                    'enrolled_at' => now(),
                ]);

                // progress simulation
                foreach ($course->lessons as $lesson) {

                    if (rand(0, 1)) {
                       LessonProgress::create([
                            'user_id' => $student->id,
                            'lesson_id' => $lesson->id,
                            'completed_at' => now()->subDays(rand(0, 10)),
                            'watch_time' => rand(100, 1000),
                        ]);
                    }
                }
            }
        });
    }
}
