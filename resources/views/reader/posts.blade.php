@extends('layouts.app')

@section('title', 'Jelajahi Tulisan')

@section('content')
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">Jelajahi Tulisan</h1>
            <p class="mt-2 text-slate-600">
                @if (request()->filled('search'))
                    Hasil pencarian untuk "{{ request('search') }}"
                @else
                    Temukan tulisan berdasarkan judul yang Anda cari.
                @endif
            </p>
        </div>
    </div>

    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-end">
        <form action="{{ route('reader.posts.index') }}" method="GET" role="search" class="flex w-full flex-col gap-3 sm:w-full sm:max-w-xl sm:flex-row">
            <label for="post-search" class="sr-only">Cari tulisan</label>
            <div class="relative flex-1">
                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                    class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"
                    viewBox="0 0 24 24" fill="none">
                    <circle cx="10.8" cy="10.8" r="7.3" stroke="currentColor" stroke-width="1.8" />
                    <path d="m16.2 16.2 4.3 4.3" stroke="currentColor" stroke-linecap="round" stroke-width="1.8" />
                </svg>
                <input
                    id="post-search"
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama postingan..."
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:bg-white"
                >
            </div>
            <button
                type="submit"
                class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
            >
                Cari post
            </button>
            @if (request()->filled('search'))
                <a
                    href="{{ route('reader.posts.index') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 transition hover:border-slate-300 hover:bg-slate-50 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                >
                    Reset
                </a>
            @endif
        </form>
    </div>

    @if ($posts->isNotEmpty())
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($posts as $post)
                <x-reader.article-card :post="$post" />
            @endforeach
        </div>

        @if ($posts->hasPages())
            <div class="mt-4">
                {{ $posts->links() }}
            </div>
        @endif
    @else
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
            <p class="font-semibold text-slate-800">Tulisan tidak ditemukan</p>
            <p class="mt-1 text-sm text-slate-500">
                @if (request()->filled('search'))
                    Tidak ada tulisan yang cocok dengan kata kunci pencarian Anda.
                @else
                    Belum ada tulisan yang tersedia untuk dibaca.
                @endif
            </p>
            @if (request()->filled('search'))
                <a
                    href="{{ route('reader.posts.index') }}"
                    class="mt-4 inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                >
                    Reset pencarian
                </a>
            @endif
        </div>
    @endif
@endsection
