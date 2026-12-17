<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function addComment(Request $request){
       $data = $request->validate([
        'user_id'=>['required', 'exists:users,id'],
        'post_id'=>['required', 'exists:posts,id'],
        'content'=>['required', 'string', 'max:500']
       ]);

       Comment::create($data);
       return redirect()->back()->with([
        'success'=>true,
        'message'=>'Komentar berhasil ditambahkan'
       ]);
    }
}
