@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <article class="mx-auto max-w-4xl">
        <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-indigo-600 transition hover:text-indigo-700">← Kembali ke post</a>

        <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <a href="{{ route('categories.show', $post->category) }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">{{ $post->category->name }}</a>
                    <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">{{ $post->title }}</h1>
                    <p class="mt-3 text-sm text-slate-500">Ditulis oleh {{ $post->user->name }} · {{ $post->created_at->format('d M Y') }}</p>
                </div>
                <a href="{{ route('posts.edit', $post) }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Ubah post</a>
            </div>

            <div class="mt-8 border-t border-slate-100 pt-6">
                <div class="whitespace-pre-line break-words text-base leading-8 text-slate-700">{{ $post->content }}</div>
            </div>
        </div>
    </article>
@endsection
