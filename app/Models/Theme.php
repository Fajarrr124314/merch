<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Theme extends Model
{
    protected $fillable = [
        'name',
        'description',
        'season',
        'start_date',
        'end_date',
        'color_palette',
        'guideline_image',
        'status',
        'target_branches',
        'photo_slot_labels',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'color_palette' => 'array',
            'target_branches' => 'array',
            'photo_slot_labels' => 'array',
        ];
    }

    /**
     * Get dynamic label for a photo upload slot (1..4) with default fallback.
     */
    public function getSlotLabel(int $slotIndex, string $defaultLabel): string
    {
        $labels = $this->photo_slot_labels;
        $key = 'slot_' . $slotIndex;
        if (is_array($labels) && !empty($labels[$key])) {
            return trim($labels[$key]);
        }
        return $defaultLabel;
    }

    /**
     * Get submissions for this theme.
     */
    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }
}
