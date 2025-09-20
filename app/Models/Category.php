<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['parent_id', 'name'];

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    // Renamed method
    public function createView()
    {
        $categories = Category::whereNotNull('parent_id')->get();
        return view('layouts.forum.create-thread', compact('categories'));
    }
}