<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'content',
        'status',
        'user_id',
        'category_id',
        'image'
    ];

   
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}