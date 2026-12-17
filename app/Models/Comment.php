<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    /** @use HasFactory<\Database\Factories\CommentFactory> */
    use HasFactory;
        protected $fillable = [
        "user_id",
        "post_id",
        "parrent",
        "content"
    ];

    public function user(){
        $this->belongsTo(User::class);
    }

    public function post(){
        $this->belongsTo(Post::class);
    }

    public function parrent(){
        $this->belongsTo(Comment::class);
    }

    public function replies(){
        $this->hasMany(Comment::class);
    }
}
