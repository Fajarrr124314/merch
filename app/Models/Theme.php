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
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'color_palette' => 'array',
            'target_branches' => 'array',
        ];
    }

    /**
     * Get submissions for this theme.
     */
    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }
}
