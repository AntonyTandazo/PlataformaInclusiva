<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'title',
        'description',
        'language_type',
        'variant',
        'level',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    public function units()
    {
        return $this->hasMany(Unit::class, 'course_id');
    }

    public function lessons()
    {
        return $this->hasMany(Lesson::class, 'unit_id')
            ->with('unit');
    }
}
