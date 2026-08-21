<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Region extends Model
{
    protected $fillable = [
        'name',
        'code',
    ];

    /**
     * Get users belonging to this region.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'region_id');
    }

    /**
     * Get staff stores in this region.
     */
    public function stores(): HasMany
    {
        return $this->hasMany(User::class, 'region_id')->where('role', 'staff');
    }
}
