<?php

use App\Http\Controllers\CertificateController;
use App\Http\Controllers\ProfileController;
use App\Livewire\Courses\CourseIndex;
use App\Livewire\Courses\CourseShow;
use App\Livewire\Courses\EnrollmentCheckout;
use App\Livewire\Courses\LessonPlayer;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/certificates/{certificate}', [CertificateController::class, 'show'])->name('certificates.show');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/courses', CourseIndex::class)->name('courses.index');
Route::get('/courses/{course:slug}', CourseShow::class)->name('courses.show');

Route::middleware('auth')->group(function () {
    Route::get('/courses/{course:slug}/enroll', EnrollmentCheckout::class)->name('courses.enroll.checkout');
    Route::get('/courses/{course:slug}/lessons/{lesson:slug}', LessonPlayer::class)
        ->scopeBindings()
        ->name('courses.lessons.show');
});

require __DIR__.'/auth.php';
