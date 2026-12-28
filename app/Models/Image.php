<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Image extends Model
{
    protected $primaryKey = 'img_id';
    protected $guarded = [];

    public $timestamps = false;


    public function parent_folder(): BelongsTo
    {
        return $this->belongsTo('folders', 'folder_id', 'folders_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany('images', 'folder_id', 'folder_id');
    }
}
