@extends('layouts.app')

@section('title', 'Dashboard — Readspace')

@section('content')
    @php
        $user = request()->user();
        $firstName = explode(' ', trim($user->name))[0];
        $featuredPosts = $posts->take(3);
        $recentPosts = $posts->skip(3);
    @endphp

    <div class="mx-auto max-w-[1200px] space-y-8">
        <header class="flex flex-col gap-4 border-b border-[#E8E8EC] pb-6 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-medium text-[#5038F5]">Your reading room</p>
                <h1 class="mt-1 text-[26px] font-semibold leading-[1.2] tracking-[-0.02em] text-[#171717] sm:text-[28px]">
                    Good day, {{ $firstName }}
                </h1>
                <p class="mt-1.5 text-[14px] text-[#737373]">Find a fresh idea for your day</p>
            </div>

            <form action="{{ route('reader.posts.index') }}" method="GET" role="search" class="relative w-full sm:w-72">
                <label for="dashboard-search" class="sr-only">Search articles</label>
                <svg
                    class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#737373]"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <circle cx="11" cy="11" r="8" />
                    <path d="m21 21-4.3-4.3" />
                </svg>
                <input
                    id="dashboard-search"
                    type="search"
                    name="search"
                    placeholder="Search articles"
                    class="h-10 w-full rounded-lg border border-[#E8E8EC] bg-white pl-9 pr-3 text-[14px] text-[#171717] placeholder:text-[#A3A3A3] transition-colors duration-150 focus:border-[#5038F5] focus:outline-none focus:ring-2 focus:ring-[#5038F5]/15"
                >
            </form>
        </header>

        <section
            aria-label="Your reading overview"
            class="grid grid-cols-1 divide-y divide-[#E8E8EC] rounded-xl border border-[#E8E8EC] bg-white sm:grid-cols-3 sm:divide-x sm:divide-y-0"
        >
            <div class="px-5 py-4">
                <p class="text-xs font-medium text-[#737373]">Posts read</p>
                <p class="mt-1.5 text-[22px] font-semibold leading-tight tabular-nums text-[#171717]">
                    {{ $totalRead }}
                </p>
                <p class="mt-1 text-xs text-[#737373]">In your reading history</p>
            </div>

            <div class="px-5 py-4">
                <p class="text-xs font-medium text-[#737373]">Your comments</p>
                <p class="mt-1.5 text-[22px] font-semibold leading-tight tabular-nums text-[#171717]">
                    {{ $totalComments }}
                </p>
                <a
                    href="{{ route('reader.comments.index') }}"
                    class="mt-1 inline-flex items-center gap-1 rounded text-xs font-medium text-[#5038F5] transition-colors duration-150 hover:text-[#4028E0] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#5038F5]/40"
                >
                    View your comments
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>

            <div class="px-5 py-4">
                <p class="text-xs font-medium text-[#737373]">Recent activity</p>
                @if ($recentComment && $recentComment->post)
                    <a
                        href="{{ route('reader.posts.show', $recentComment->post) . '#comments' }}"
                        class="mt-1.5 block truncate rounded text-[14px] font-medium text-[#171717] transition-colors duration-150 hover:text-[#5038F5] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#5038F5]/40"
                    >
                        {{ $recentComment->post->title }}
                    </a>
                    <p class="mt-1 text-xs text-[#737373]">
                        Commented {{ $recentComment->created_at->diffForHumans() }}
                    </p>
                @else
                    <p class="mt-1.5 text-[14px] font-medium text-[#171717]">No recent comments yet</p>
                    <p class="mt-1 text-xs text-[#737373]">Comment on an article to see it here</p>
                @endif
            </div>
        </section>

        <section aria-labelledby="latest-articles-heading" class="space-y-6">
            <div class="flex items-baseline justify-between gap-4">
                <h2 id="latest-articles-heading" class="text-[20px] font-semibold tracking-[-0.015em] text-[#171717] sm:text-[22px]">
                    Latest articles
                </h2>
                <a
                    href="{{ route('reader.posts.index') }}"
                    class="inline-flex items-center gap-1 rounded text-[14px] font-medium text-[#5038F5] transition-colors duration-150 hover:text-[#4028E0] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#5038F5]/40"
                >
                    Explore all
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>

            @if ($posts->isNotEmpty())
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($featuredPosts as $post)
                        <x-reader.article-card :post="$post" />
                    @endforeach
                </div>

                @if ($recentPosts->isNotEmpty())
                    <div class="space-y-3 pt-2">
                        <h3 class="text-xs font-medium text-[#737373]">More recent articles</h3>
                        <div class="divide-y divide-[#E8E8EC] rounded-xl border border-[#E8E8EC] bg-white">
                            @foreach ($recentPosts as $post)
                                <article class="flex flex-col gap-3 px-5 py-4 transition-colors duration-150 hover:bg-[#FAFAFC] sm:flex-row sm:items-center sm:justify-between sm:gap-6">
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center gap-2 text-xs text-[#737373]">
                                            <span class="font-medium text-[#5038F5]">{{ $post->category->name }}</span>
                                            <span aria-hidden="true">&middot;</span>
                                            <time datetime="{{ $post->created_at->toDateString() }}" class="tabular-nums">
                                                {{ $post->created_at->format('M j, Y') }}
                                            </time>
                                        </div>
                                        <h4 class="mt-1 text-[16px] font-semibold leading-snug text-[#171717]">
                                            <a
                                                href="{{ route('reader.posts.show', $post) }}"
                                                class="rounded transition-colors duration-150 hover:text-[#5038F5] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#5038F5]/40"
                                            >
                                                {{ $post->title }}
                                            </a>
                                        </h4>
                                        <p class="mt-1 line-clamp-1 text-[14px] text-[#737373]">
                                            {{ \App\Helper\TextHelper::excerptWordsByLength($post->content, 120) }}
                                        </p>
                                    </div>

                                    <div class="flex shrink-0 items-center justify-between gap-4 sm:justify-end">
                                        <span class="text-xs tabular-nums text-[#737373]">
                                            {{ $post->user->name }} &middot; {{ $post->comments_count }} {{ Str::plural('comment', $post->comments_count) }}
                                        </span>
                                        <a
                                            href="{{ route('reader.posts.show', $post) }}"
                                            class="inline-flex items-center gap-1 rounded-md px-2 py-1 text-[13px] font-medium text-[#5038F5] transition-colors duration-150 hover:bg-[#5038F5]/[0.06] hover:text-[#4028E0] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#5038F5]/40"
                                        >
                                            Read article
                                            <span aria-hidden="true">&rarr;</span>
                                        </a>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($posts->hasPages())
                    <div class="pt-2">
                        {{ $posts->links('reader.partials.pagination') }}
                    </div>
                @endif
            @else
                <div class="rounded-xl border border-dashed border-[#D4D4DD] bg-white px-6 py-12 text-center">
                    <p class="text-[15px] font-medium text-[#171717]">No articles published yet</p>
                    <p class="mt-1 text-[14px] text-[#737373]">Published stories will appear here as soon as they are available</p>
                </div>
            @endif
        </section>
    </div>
@endsection
