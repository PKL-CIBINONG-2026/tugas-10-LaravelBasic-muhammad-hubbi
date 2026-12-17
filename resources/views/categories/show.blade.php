@extends('layouts.app')

@section('title', $category->name)

@section('content')
    <div class="mx-auto max-w-4xl">
        <a href="{{ route('categories.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-indigo-600 transition hover:text-indigo-700">← Kembali ke kategori</a>

        <article class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wider text-indigo-600">Kategori</p>
                    <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">{{ $category->name }}</h1>
                    <p class="mt-2 text-sm text-slate-500">Slug: {{ $category->slug }}</p>
                </div>
                <a href="{{ route('categories.edit', $category) }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Ubah kategori</a>
            </div>

            <div class="mt-8 border-t border-slate-100 pt-6">
                <h2 class="text-sm font-semibold uppercase tracking-wider text-slate-500">Deskripsi</h2>
                <p class="mt-3 whitespace-pre-line leading-7 text-slate-700">{{ $category->description ?: 'Tidak ada deskripsi.' }}</p>
            </div>
        </article>

        <section class="mt-8">
            <div class="mb-4 flex items-end justify-between gap-4">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Post dalam kategori ini</h2>
                    <p class="mt-1 text-sm text-slate-600">{{ $posts->total() }} post</p>
                </div>
            </div>
            <div class="space-y-3">
                @forelse ($posts as $post)
                    <a href="{{ route('posts.show', $post) }}" class="block rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-indigo-200 hover:bg-slate-50">
                        <h3 class="font-semibold text-slate-900">{{ $post->title }}</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">{{ App\Helper\TextHelper::excerptWordsByLength($post->content, 120) }}</p>
                    </a>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-10 text-center text-sm text-slate-500">Belum ada post dalam kategori ini.</div>
                @endforelse
            </div>
            @if ($posts->hasPages())
                <div class="mt-4">{{ $posts->links() }}</div>
            @endif
        </section>
    </div>
@endsection
