<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    protected $casts = ['youtube' => 'array'];

    public function supportVideo(): ?array
    {
        $item = $this->youtube ?? (config('lesson_videos')[$this->unit->course->slug.'|'.$this->title] ?? null);

        return isset($item['id']) && preg_match('/^[a-zA-Z0-9_-]{11}$/D', $item['id']) ? $item : null;
    }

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
