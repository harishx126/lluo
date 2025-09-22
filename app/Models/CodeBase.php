<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CodeBase extends Model
{
    //
        protected $fillable = [
        'post_id',
        'user_id',
        'file_name',
        'file_path',
        'language',
        'size',
    ];

    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
