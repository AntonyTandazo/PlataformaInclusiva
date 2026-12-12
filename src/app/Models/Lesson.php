<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    protected $fillable = [
        'unit_id',
        'position',
        'title',
        'summary',
        'est_minutes',
        'xp_reward',
    ];

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function lessonContents()
    {
        return $this->hasMany(LessonContent::class, 'lesson_id');
    }

    public function exercises()
    {
        return $this->hasMany(Exercise::class, 'lesson_id');
    }
}
