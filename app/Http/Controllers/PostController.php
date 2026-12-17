<?php

namespace App\Http\Controllers;

use App\Http\Requests\ValidatePostRequest;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $posts = Post::with(['user', 'category'])->when(
            $request->query('search'),
            fn ($query, $search) => $query->where('title', 'like', "%{$search}%")
        )
            ->latest()
            ->paginate(8)
            ->withQueryString()
            ->onEachSide(1);

        return view('posts.index', [
            'posts' => $posts,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $categories = Category::all();

        return view('posts.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ValidatePostRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $data['slug'] = Str::slug($data['title']);
        $request->user()->posts()->create($data);

        return redirect()->route('posts.index')->with([
            'success' => true,
            'message' => 'Post berhasil dibuat',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post): View
    {
        $post->load(['user', 'category']);

        return view('posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post): View
    {
        $categories = Category::all();

        return view('posts.edit', compact('post', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ValidatePostRequest $request, Post $post): RedirectResponse
    {
        $data = $request->validated();

        $data['slug'] = Str::slug($data['title']);
        $post->update($data);

        return redirect()->route('posts.index')->with([
            'success' => true,
            'message' => 'Post berhasil diubah',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return redirect()->route('posts.index')->with([
            'success' => true,
            'message' => 'Post berhasil dihapus',
        ]);
    }
}
