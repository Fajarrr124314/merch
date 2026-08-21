<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StandardVmCategory extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'icon',
        'sort_order',
    ];

    /**
     * Get items in this category.
     */
    public function items(): HasMany
    {
        return $this->hasMany(StandardVmItem::class, 'category_id')->orderBy('sort_order', 'asc');
    }
}
