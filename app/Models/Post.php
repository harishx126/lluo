<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    //
    protected $fillable = ['thread_id','user_id','content','reply_id','parent_post_id'];
    public function thread()
   {
    return $this->belongsTo(Thread::class);
   }

   public function user()
   {
    return $this->belongsTo(User::class);
   }
 public function votes()
{
    return $this->hasMany(\App\Models\PostVote::class);
}

public function parent() {
    return $this->belongsTo(Post::class, 'reply_id');
}

public function replies() {
    return $this->hasMany(Post::class, 'reply_id');
}

public function parent_reply() {
    return $this->hasMany(Post::class, 'parent_post_id');
}
public function media()
{
    return $this->hasMany(Media::class, 'post_id');
}
public function attachments()
{
    return $this->hasMany(Attachment::class,'post_id');
}
    public function CodeBase()
    {
        return $this->hasMany(CodeBase::class, 'post_id');
    }
}
