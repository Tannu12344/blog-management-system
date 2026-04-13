<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Category extends Model
{
    // 👉 Allow mass assignment
    protected $fillable = ['name'];

    // 👉 Relationship: Category has many posts
    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}