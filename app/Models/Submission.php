<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Submission extends Model
{
    protected $fillable = [
        'theme_id',
        'user_id',
        'store_name',
        'photo_window',
        'photo_mannequin',
        'photo_shelf',
        'photo_focal_point',
        'extra_photos',
        'status',
        'feedback',
    ];

    protected function casts(): array
    {
        return [
            'extra_photos' => 'array',
        ];
    }

    /**
     * Get the theme associated with this submission.
     */
    public function theme(): BelongsTo
    {
        return $this->belongsTo(Theme::class);
    }

    /**
     * Get the user (store staff) who made this submission.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
