@extends('layouts.app')

@section('title', 'My Comments — Readspace')

@section('content')
    <div class="mx-auto max-w-[820px] space-y-6">
        <header class="border-b border-[#E8E8EC] pb-6">
            <h1 class="text-[26px] font-semibold leading-[1.2] tracking-[-0.02em] text-[#171717] sm:text-[28px]">
                My comments
            </h1>
            <p class="mt-1.5 text-[14px] text-[#737373]">
                Your comments across published articles
            </p>
        </header>

        @if ($comments->isNotEmpty())
            <div class="divide-y divide-[#E8E8EC] rounded-xl border border-[#E8E8EC] bg-white">
                @foreach ($comments as $comment)
                    <article class="p-5 sm:px-6 sm:py-5">
                        <p class="whitespace-pre-line text-[15px] leading-[1.6] text-[#262626]">
                            {{ $comment->content }}
                        </p>

                        <div class="mt-3.5 flex flex-wrap items-center justify-between gap-3">
                            <div class="min-w-0">
                                @if ($comment->post)
                                    <p class="truncate text-[13px] font-medium text-[#171717]">
                                        {{ $comment->post->title }}
                                    </p>
                                @endif
                                <time datetime="{{ $comment->created_at->toIso8601String() }}" class="mt-0.5 block text-xs tabular-nums text-[#737373]">
                                    {{ $comment->created_at->format('M j, Y · g:i A') }}
                                </time>
                            </div>

                            @if ($comment->post)
                                <a
                                    href="{{ route('reader.posts.show', $comment->post) . '#comments' }}"
                                    class="inline-flex shrink-0 items-center gap-1 rounded-md px-2.5 py-1.5 text-[13px] font-medium text-[#5038F5] transition-colors duration-150 hover:bg-[#5038F5]/[0.06] hover:text-[#4028E0] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#5038F5]/40"
                                >
                                    Go to post
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($comments->hasPages())
                <div class="pt-2">
                    {{ $comments->links('reader.partials.pagination') }}
                </div>
            @endif
        @else
            <div class="rounded-xl border border-dashed border-[#D4D4DD] bg-white px-6 py-14 text-center">
                <p class="text-[15px] font-medium text-[#171717]">No comments yet</p>
                <p class="mt-1 text-[14px] text-[#737373]">
                    Your comments will appear here once you reply to an article
                </p>
                <a
                    href="{{ route('reader.posts.index') }}"
                    class="mt-4 inline-flex items-center gap-1 rounded-lg bg-[#5038F5] px-4 py-2 text-[14px] font-medium text-white transition-colors duration-150 hover:bg-[#4028E0]"
                >
                    Explore posts
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        @endif
    </div>
@endsection
