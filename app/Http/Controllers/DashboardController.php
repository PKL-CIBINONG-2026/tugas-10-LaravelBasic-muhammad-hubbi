<?php
namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function dashboard(Request $request): View
    {
        $posts = Post::with(['user', 'category'])->withCount('comments')->latest()->paginate(6);

        return view('reader.dashboard', [
            'posts' => $posts,
            'totalRead' => $request->user()->readPosts()->count(),
            'totalComments' => $request->user()->comments()->count(),
            'recentComment' => $request->user()->comments()->with('post')->latest()->first(),
            'lastReadPost' => $request->user()->readPosts()
                ->with(['user', 'category'])
                ->withCount('comments')
                ->orderByPivotDesc('read_at')
                ->first(),
        ]);
    }
}
