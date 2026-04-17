<?php

declare(strict_types=1);

namespace App\Livewire\Courses;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.student')]
#[Title('Enroll')]
class EnrollmentCheckout extends Component
{
    public Course $course;

    public string $pageTitle = 'Enroll';

    public string $cardholder = '';

    public string $cardNumber = '4242424242424242';

    public string $cardExpiry = '12/30';

    public string $cardCvc = '123';

    public function mount(Course $course): void
    {
        $this->course = Course::query()
            ->published()
            ->whereKey($course->getKey())
            ->select(['id', 'title', 'slug', 'thumbnail', 'rating'])
            ->firstOrFail();

        $this->pageTitle = 'Enroll · '.$this->course->title;

        if ($this->alreadyEnrolled()) {
            session()->flash('status', 'already-enrolled');

            $this->redirect(route('courses.show', $this->course), navigate: true);
        }
    }

    public function completeMockPayment(): mixed
    {
        $user = Auth::user();
        if ($user === null) {
            return $this->redirectRoute('login');
        }

        $this->validate([
            'cardholder' => ['required', 'string', 'max:255'],
            'cardNumber' => ['required', 'string', 'max:19'],
            'cardExpiry' => ['required', 'string', 'max:5'],
            'cardCvc' => ['required', 'string', 'max:4'],
        ], [], [
            'cardholder' => 'name on card',
        ]);

        $digits = preg_replace('/\D/', '', $this->cardNumber) ?? '';

        if (strlen($digits) < 15 || ! str_starts_with($digits, '4242')) {
            $this->addError('cardNumber', 'Mock payment: use the sample card starting with 4242 (e.g. 4242 4242 4242 4242).');

            return null;
        }

        Enrollment::query()->firstOrCreate(
            [
                'user_id' => $user->getKey(),
                'course_id' => $this->course->getKey(),
            ],
            ['enrolled_at' => now()],
        );

        session()->flash('status', 'enrollment-success');

        return $this->redirect(route('courses.show', $this->course), navigate: true);
    }

    protected function alreadyEnrolled(): bool
    {
        $user = Auth::user();
        if ($user === null) {
            return false;
        }

        return Enrollment::query()
            ->where('user_id', $user->getKey())
            ->where('course_id', $this->course->getKey())
            ->exists();
    }

    public function render(): View
    {
        return view('livewire.courses.enrollment-checkout');
    }
}
