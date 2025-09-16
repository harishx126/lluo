<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attachment extends Model
{
    protected $fillable = [
        'post_id',
        'user_id',
        'file_name',
        'file_path',
        'file_type',
        'size',
    ];

    public function post()
    {
        return $this->belongsTo(Post::class);
    }
    
}
