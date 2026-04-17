<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lesson extends Model
{
    use SoftDeletes , HasFactory;


    protected $fillable = [

        'course_id',

        'title',
        'slug',

        'video_url',

        'duration',

        'order',

        'is_published',

        'learnings',

    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }


    public function progress()
    {
        return $this->hasMany(LessonProgress::class);
    }
}
