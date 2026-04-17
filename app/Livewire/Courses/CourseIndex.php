<?php

declare(strict_types=1);

namespace App\Livewire\Courses;

use App\Models\Category;
use App\Models\Course;
use App\Models\Level;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.student')]
#[Title('Courses')]
class CourseIndex extends Component
{
    use WithPagination;

    public string $pageTitle = 'Courses';

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $category_id = '';

    #[Url(except: '')]
    public string $level_id = '';

    #[Url(except: 'newest')]
    public string $sort = 'newest';

    /**
     * @var list<string>
     */
    protected array $sortOptions = [
        'newest',
        'highest_rated',
        'most_enrolled',
    ];

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedCategoryId(): void
    {
        $this->resetPage();
    }

    public function updatedLevelId(): void
    {
        $this->resetPage();
    }

    public function updatedSort(string $value): void
    {
        if (! in_array($value, $this->sortOptions, true)) {
            $this->sort = 'newest';
        }

        $this->resetPage();
    }

    #[Computed]
    public function categories(): Collection
    {
        return Category::query()
            ->select(['id', 'name'])
            ->orderBy('name')
            ->get();
    }

    #[Computed]
    public function levels(): Collection
    {
        return Level::query()
            ->select(['id', 'name'])
            ->orderBy('name')
            ->get();
    }

    protected function coursesQuery(): Builder
    {
        $normalizedSearch = trim($this->search);

        $query = Course::query()
            ->published()
            ->select([
                'id',
                'category_id',
                'level_id',
                'instructor_id',
                'title',
                'slug',
                'description',
                'thumbnail',
                'promo_video_url',
                'rating',
                'created_at',
            ])
            ->with([
                'category:id,name',
                'level:id,name',
                'instructor:id,name,avatar',
            ])
            ->withCount([
                'enrollments',
                'lessons as published_lessons_count' => fn (Builder $lessons): Builder => $lessons->published(),
            ])
            ->when($normalizedSearch !== '', function (Builder $q) use ($normalizedSearch): void {
                $q->where('title', 'like', "%{$normalizedSearch}%");
            })
            ->when(
                $this->category_id !== '' && ctype_digit($this->category_id),
                fn (Builder $q): Builder => $q->where('category_id', (int) $this->category_id),
            )
            ->when(
                $this->level_id !== '' && ctype_digit($this->level_id),
                fn (Builder $q): Builder => $q->where('level_id', (int) $this->level_id),
            );

        return match ($this->sort) {
            'most_enrolled' => $query->orderByDesc('enrollments_count')->orderByDesc('id'),
            'highest_rated' => $query->orderByDesc('rating')->orderByDesc('id'),
            default => $query->latest('created_at'),
        };
    }

    protected function courses(): LengthAwarePaginator
    {
        return $this->coursesQuery()->paginate(12);
    }

    public function render(): View
    {
        return view('livewire.courses.course-index', [
            'courses' => $this->courses(),
        ]);
    }
}
