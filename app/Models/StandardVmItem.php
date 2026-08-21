<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StandardVmItem extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'sort_order',
    ];

    /**
     * Get category.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(StandardVmCategory::class, 'category_id');
    }

    /**
     * Get store checklist records.
     */
    public function storeChecklists(): HasMany
    {
        return $this->hasMany(StoreStandardChecklist::class, 'item_id');
    }
}
