<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChecklistTemplate extends Model
{
    protected $fillable = [
        'task_name',
        'description',
        'target_branches',
    ];

    protected function casts(): array
    {
        return [
            'target_branches' => 'array',
        ];
    }

    /**
     * Get the store checklists associated with this template.
     */
    public function storeChecklists(): HasMany
    {
        return $this->hasMany(StoreChecklist::class);
    }
}
