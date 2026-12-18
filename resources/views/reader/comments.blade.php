@extends('layouts.app')

@section('title', 'Komentar Saya')

@section('content')
    <div class="mx-auto max-w-4xl">
        <div class="mb-8">
            <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">Komentar Saya</h1>
            <p class="mt-2 text-slate-600">Daftar komentar yang pernah Anda tulis pada artikel.</p>
        </div>

        @if ($comments->isNotEmpty())
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="divide-y divide-slate-100">
                    @foreach ($comments as $comment)
                        <article class="p-6 transition hover:bg-slate-50">
                            <p class="whitespace-pre-line text-sm leading-6 text-slate-700">{{ $comment->content }}</p>

                            <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                                <div class="min-w-0">
                                    @if ($comment->post)
                                        <p class="truncate font-semibold text-slate-900">{{ $comment->post->title }}</p>
                                    @endif
                                    <time datetime="{{ $comment->created_at->toIso8601String() }}" class="mt-1 block text-xs tabular-nums text-slate-500">
                                        {{ $comment->created_at->translatedFormat('d M Y · H:i') }}
                                    </time>
                                </div>

                                @if ($comment->post)
                                    <a
                                        href="{{ route('reader.posts.show', $comment->post) . '#comments' }}"
                                        class="rounded-lg px-3 py-2 text-sm font-semibold text-indigo-600 transition hover:bg-indigo-50 hover:text-indigo-700"
                                    >
                                        Lihat post
                                    </a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            @if ($comments->hasPages())
                <div class="mt-4">
                    {{ $comments->links() }}
                </div>
            @endif
        @else
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
                <p class="font-semibold text-slate-800">Belum ada komentar</p>
                <p class="mt-1 text-sm text-slate-500">Komentar Anda akan tampil di sini setelah berdiskusi pada tulisan.</p>
                <a
                    href="{{ route('reader.posts.index') }}"
                    class="mt-4 inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700"
                >
                    Jelajahi tulisan
                </a>
            </div>
        @endif
    </div>
@endsection
