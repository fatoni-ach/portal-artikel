<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'content',
        'cover',
        'status',
        'created_at',
        'updated_at',
    ];

    function category():BelongsTo{
        return $this->belongsTo(Category::class);
    }
}
