<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StorePropInventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_id',
        'vm_prop_id',
        'good_condition',
        'damaged_condition',
        'notes',
        'last_updated_by',
    ];

    public function store()
    {
        return $this->belongsTo(User::class, 'store_id');
    }

    public function prop()
    {
        return $this->belongsTo(VmProp::class, 'vm_prop_id');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'last_updated_by');
    }

    public function getTotalAttribute()
    {
        return $this->good_condition + $this->damaged_condition;
    }
}
