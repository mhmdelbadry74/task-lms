<?php

declare(strict_types=1);

namespace App\Livewire\Courses;

use App\Models\Course;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CourseEnrollment extends Component
{
    public Course $course;

    public function enroll(): mixed
    {
        $checkoutUrl = route('courses.enroll.checkout', $this->course);

        if (! Auth::check()) {
            session()->put('url.intended', $checkoutUrl);

            return $this->redirectRoute('login', navigate: true);
        }

        return $this->redirect($checkoutUrl, navigate: true);
    }

    public function render(): View
    {
        return view('livewire.courses.course-enrollment');
    }
}
