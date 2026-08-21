<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StoreStandardChecklist extends Model
{
    protected $fillable = [
        'user_id',
        'store_name',
        'item_id',
        'auditor_id',
        'status',
        'is_completed',
        'photo_path',
        'notes',
        'finding_notes',
        'finding_photo_path',
        'fix_photo_path',
        'fix_notes',
        'admin_notes',
        'checked_at',
    ];

    protected function casts(): array
    {
        return [
            'is_completed' => 'boolean',
            'checked_at' => 'datetime',
        ];
    }

    /**
     * Get user store.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get regional auditor who filed the finding.
     */
    public function auditor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'auditor_id');
    }

    /**
     * Get standard item.
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(StandardVmItem::class, 'item_id');
    }
}
