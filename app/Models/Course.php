<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [

        'category_id',
        'level_id',
        'instructor_id',

        'title',
        'slug',

        'description',

        'thumbnail',
        'cover_image',

        'promo_video_url',

        'rating',

        'target_audience',

        'is_featured',

        'is_published',

    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'rating' => 'decimal:2',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function totalDurationMinutes(): int
    {
        if ($this->relationLoaded('lessons')) {
            return (int) $this->lessons->sum('duration');
        }

        return (int) $this->lessons()->sum('duration');
    }

    public function publishedLessonsCount(): int
    {
        if ($this->relationLoaded('lessons')) {
            return (int) $this->lessons->where('is_published', true)->count();
        }

        return (int) $this->lessons()->where('is_published', true)->count();
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function level()
    {
        return $this->belongsTo(Level::class);
    }

    public function instructor()
    {
        return $this->belongsTo(Instructor::class);
    }

    public function lessons()
    {
        return $this->hasMany(Lesson::class)
            ->orderBy('order');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }
}
