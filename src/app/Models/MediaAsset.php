<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MediaAsset extends Model
{
    protected $fillable = [
        'disk',
        'path',
        'mime',
        'duration',
        'alt_text',
        'transcript',
        'credit',
        'license',
    ];

    public function lessonContents()
    {
        return $this->hasMany(LessonContent::class, 'media_asset_id');
    }
}
