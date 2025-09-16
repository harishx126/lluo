<?php

// app/Models/Media.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    use HasFactory;
    protected $table = 'medias';

    protected $fillable = [
        'post_id',
        'file_name',
        'format',
        'mime_type',
        'path',
        'size'
    ];

    public function post()
    {
        return $this->belongsTo(Post::class);
    }
    // app/Models/Post.php
public function medias()
{
    return $this->hasMany(Media::class);
}

}
