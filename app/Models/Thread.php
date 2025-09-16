<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Thread extends Model
{
    protected $fillable = ['user_id', 'title', 'category_id', 'slug'];

    protected static function booted()
    {
        static::creating(function ($thread) {
            $thread->slug = Str::slug($thread->title);
        });
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
