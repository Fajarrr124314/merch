<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VmProp extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'category',
        'description',
        'unit',
    ];

    public function storeInventories()
    {
        return $this->hasMany(StorePropInventory::class, 'vm_prop_id');
    }
}
