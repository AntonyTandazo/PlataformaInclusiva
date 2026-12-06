<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exercise extends Model
{
    protected $fillable = [
        'lesson_id',
        'position',
        'type',
        'prompt',
        'payload',
        'xp_reward',
        'hint',
    ];

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }
}
