@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    @php
        $user = request()->user();
        $firstName = explode(' ', trim($user->name))[0];
        $featuredPost = $posts->first();
        $recentPosts = $posts->skip(1);
    @endphp

    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Halo, {{ $firstName }}</h1>
            <p class="mt-2 text-slate-600">Temukan bacaan dan lanjutkan percakapan Anda.</p>
            <p class="mt-2 text-sm text-slate-500">{{ $totalRead }} tulisan dibaca · {{ $totalComments }} komentar ditulis</p>
        </div>

        <form action="{{ route('reader.posts.index') }}" method="GET" role="search" class="flex w-full flex-col gap-3 sm:w-full sm:max-w-xl sm:flex-row">
            <label for="dashboard-search" class="sr-only">Cari tulisan</label>
            <div class="relative flex-1">
                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none">
                    <circle cx="10.8" cy="10.8" r="7.3" stroke="currentColor" stroke-width="1.8" />
                    <path d="m16.2 16.2 4.3 4.3" stroke="currentColor" stroke-linecap="round" stroke-width="1.8" />
                </svg>
                <input id="dashboard-search" type="search" name="search" placeholder="Cari nama postingan..." class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-500">
            </div>
            <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Cari post</button>
        </form>
    </div>

    <section aria-labelledby="continue-reading-heading" class="mb-10 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Lanjutkan membaca</p>
        @if ($lastReadPost)
            <h2 id="continue-reading-heading" class="mt-2 text-2xl font-bold tracking-tight text-slate-900">{{ $lastReadPost->title }}</h2>
            <p class="mt-2 text-sm text-slate-600">{{ $lastReadPost->user->name }} · terakhir dibuka {{ \Illuminate\Support\Carbon::parse($lastReadPost->pivot->read_at)->diffForHumans() }}</p>
            <a href="{{ route('reader.posts.show', $lastReadPost) }}" class="mt-5 inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Lanjutkan</a>
        @elseif ($featuredPost)
            <h2 id="continue-reading-heading" class="mt-2 text-2xl font-bold tracking-tight text-slate-900">{{ $featuredPost->title }}</h2>
            <p class="mt-2 text-sm text-slate-600">Belum ada riwayat bacaan. Mulai dari tulisan terbaru ini.</p>
            <a href="{{ route('reader.posts.show', $featuredPost) }}" class="mt-5 inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Mulai membaca</a>
        @else
            <h2 id="continue-reading-heading" class="mt-2 text-2xl font-bold tracking-tight text-slate-900">Belum ada riwayat bacaan</h2>
            <p class="mt-2 text-sm text-slate-600">Tulisan yang tersedia akan muncul di sini saat Anda mulai membaca.</p>
        @endif
    </section>

    @if ($recentComment && $recentComment->post)
        <a href="{{ route('reader.posts.show', $recentComment->post) . '#comments' }}" class="mb-10 block rounded-xl border border-slate-200 bg-white px-5 py-4 text-sm transition hover:border-indigo-200 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Aktivitas terbaru</span>
            <span class="mt-1 block font-semibold text-slate-900">Komentar Anda di {{ $recentComment->post->title }}</span>
            <span class="mt-1 block text-slate-600">{{ $recentComment->created_at->diffForHumans() }}</span>
        </a>
    @endif

    <section aria-labelledby="latest-articles-heading">
        <div class="mb-6 flex items-end justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Terbaru</p>
                <h2 id="latest-articles-heading" class="mt-2 text-2xl font-bold tracking-tight text-slate-900">Tulisan terbaru</h2>
            </div>
            <a href="{{ route('reader.posts.index') }}" class="text-sm font-semibold text-indigo-600 transition hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">Lihat semua</a>
        </div>

        @if ($featuredPost)
            <x-reader.article-card :post="$featuredPost" featured />

            @if ($recentPosts->isNotEmpty())
                <div class="mt-8">
                    <p class="mb-3 text-xs font-semibold uppercase tracking-wider text-slate-500">Tulisan lainnya</p>
                    <div class="space-y-4">
                        @foreach ($recentPosts as $post)
                            <x-reader.article-card :post="$post" />
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($posts->hasPages())
                <div class="mt-6">{{ $posts->links() }}</div>
            @endif
        @else
            <div class="rounded-2xl border border-slate-200 bg-white px-6 py-12 text-center shadow-sm">
                <p class="font-semibold text-slate-800">Belum ada tulisan</p>
                <p class="mt-1 text-sm text-slate-500">Tulisan yang diterbitkan akan tampil di sini.</p>
            </div>
        @endif
    </section>
@endsection
