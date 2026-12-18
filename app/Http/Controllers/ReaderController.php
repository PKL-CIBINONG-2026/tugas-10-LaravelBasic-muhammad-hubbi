<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReaderController extends Controller
{
    public function dashboard(Request $request): View
    {
        $posts = Post::with(['user', 'category'])->withCount('comments')->latest()->paginate(6);

        return view('reader.dashboard', [
            'posts' => $posts,
            'totalRead' => $request->user()->readPosts()->count(),
            'totalComments' => $request->user()->comments()->count(),
            'recentComment' => $request->user()->comments()->with('post')->latest()->first(),
        ]);
    }

    public function posts(Request $request): View
    {
        $posts = Post::with(['user', 'category'])->withCount('comments')
            ->when($request->string('search')->trim()->isNotEmpty(), fn ($query) => $query->where('title', 'like', '%'.$request->string('search')->trim().'%'))
            ->latest()->paginate(9)->withQueryString();

        return view('reader.posts', compact('posts'));
    }

    public function show(Request $request, Post $post): View
    {
        $request->user()->readPosts()->syncWithoutDetaching([$post->id => ['read_at' => now()]]);
        $post->load(['user', 'category', 'comments.user'])->loadCount('comments');

        return view('reader.show', compact('post'));
    }

    public function comments(Request $request): View
    {
        $comments = $request->user()->comments()->with('post')->latest()->paginate(10);

        return view('reader.comments', compact('comments'));
    }

    public function profile(): View
    {
        return view('reader.profile');
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'email' => ['required', 'email', 'max:60', 'unique:users,email,'.$request->user()->id],
        ]);
        $request->user()->update($data);

        return back()->with(['success' => true, 'message' => 'Profil berhasil diperbarui.']);
    }
}
