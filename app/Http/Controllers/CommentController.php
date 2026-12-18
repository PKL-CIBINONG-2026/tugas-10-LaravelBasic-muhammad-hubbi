<?php

namespace App\Http\Controllers;

use App\Enum\UserRole;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Post $post): RedirectResponse
    {
        $data = $request->validate(['content' => ['required', 'string', 'max:500']]);
        $request->user()->comments()->create(['post_id' => $post->id, 'content' => $data['content']]);

        return back()->with(['success' => true, 'message' => 'Komentar berhasil dikirim.']);
    }

    public function update(Request $request, Comment $comment): RedirectResponse
    {
        abort_unless($comment->user_id === $request->user()->id, 403);
        $data = $request->validate(['content' => ['required', 'string', 'max:500']]);
        $comment->update($data);

        return back()->with(['success' => true, 'message' => 'Komentar berhasil diperbarui.']);
    }

    public function destroy(Request $request, Comment $comment): RedirectResponse
    {
        $isOwner = $comment->user_id === $request->user()->id;
        $isAdmin = $request->user()->role === UserRole::ADMIN->value;

        abort_unless($isOwner || $isAdmin, 403);
        $comment->delete();

        return back()->with(['success' => true, 'message' => 'Komentar berhasil dihapus.']);
    }
}
