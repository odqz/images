<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    protected $primaryKey = 'item_id';
    protected $guarded = [];
    
    public $timestamps = false;

    public function childItems(): HasMany
    {
        return $this->hasMany(Item::class, 'parent_item_id', 'item_id');
    }

    public function parentItem(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'parent_item_id', 'item_id');
    }
}