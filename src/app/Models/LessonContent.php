<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LessonContent extends Model
{
    protected $fillable = [
        'lesson_id',
        'position',
        'type',
        'body',
        'media_asset_id',
        'alt_text',
        'transcript',
    ];

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    public function mediaAsset()
    {
        return $this->belongsTo(MediaAsset::class, 'media_asset_id');
    }
}
