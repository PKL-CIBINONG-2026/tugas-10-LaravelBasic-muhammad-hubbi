<?php

namespace App\Http\Controllers;

use App\Http\Requests\ValidateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $categories = Category::when(
            $request->query('search'),
            fn ($query, $search) => $query->where('name', 'like', "%{$search}%")
        )
            ->latest()
            ->paginate(8)
            ->withQueryString()
            ->onEachSide(1);

        return view('categories.index', [
            'categories' => $categories,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ValidateCategoryRequest $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:30'],
            'description' => ['required', 'string'],
        ], [
            'name.required' => 'Nama wajib diisi',
            'description.required' => 'Deskripsi wajib diisi',
        ]);

        $data['slug'] = Str::slug($data['name']);

        Category::create($data);

        return redirect('/categories')->with([
            'success' => true,
            'message' => 'data berhasil dibuat',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        $posts = $category->posts()
            ->latest()
            ->paginate(8);

        return view('categories.show', compact('category', 'posts'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = Category::find($id);

        return view('categories.edit', [
            'category' => $data,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ValidateCategoryRequest $request, string $id)
    {
        $data = $request->validate([
            'name' => ['required', 'string'],
            'description' => ['required', 'string'],
        ], [
            'name.required' => 'Nama wajib diisi',
            'description.required' => 'Deskripsi wajib diisi',
        ]);
        $category = Category::find($id);
        $category->update($data);

        return redirect('/categories')->with([
            'success' => true,
            'message' => 'data berhasil diubah',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = Category::find($id);
        $data->delete();

        return redirect('/categories')->with([
            'success' => true,
            'message' => 'data berhasil dihapus',
        ]);
    }
}
