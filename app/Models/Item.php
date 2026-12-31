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

    public function child_items(): HasMany
    {
        return $this->hasMany('items', 'item_id', 'item_id');
    }

    public function parent_item(): BelongsTo
    {
        return $this->belongsTo('items', 'item_id', 'items_id');
    }
}
