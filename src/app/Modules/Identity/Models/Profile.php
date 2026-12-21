<?php

namespace App\Modules\Identity\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Profile extends Model
{
    use HasFactory;

    public const DEFAULT_ACCESSIBILITY_PREFERENCES = [
        'high_contrast' => false,
        'font_size' => 'normal',
        'reduce_motion' => false,
    ];

    protected $fillable = [
        'user_id',
        'display_name',
        'accessibility_preferences',
    ];

    protected $casts = [
        'accessibility_preferences' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the accessibility preferences merged with their defaults.
     *
     * @return array{high_contrast: bool, font_size: string, reduce_motion: bool}
     */
    public function preferences(): array
    {
        return array_merge(
            self::DEFAULT_ACCESSIBILITY_PREFERENCES,
            $this->accessibility_preferences ?? []
        );
    }
}
