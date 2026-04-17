<?php

namespace App\Models;

use Database\Factories\LevelFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Level extends Model
{
    /** @use HasFactory<LevelFactory> */
    use HasFactory;

    protected $fillable = ['name', 'color'];

    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}
