@extends('layouts.app')

@section('title', 'Explore Posts — Readspace')

@section('content')
    <div class="mx-auto max-w-[1200px] space-y-6">
        <header class="flex flex-col gap-4 border-b border-[#E8E8EC] pb-6 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-[26px] font-semibold leading-[1.2] tracking-[-0.02em] text-[#171717] sm:text-[28px]">
                    Explore posts
                </h1>
                <p class="mt-1.5 text-[14px] text-[#737373]">
                    @if (request()->filled('search'))
                        Showing results for "{{ request('search') }}"
                    @else
                        Browse published articles across categories
                    @endif
                </p>
            </div>

            <form action="{{ route('reader.posts.index') }}" method="GET" role="search" class="flex w-full items-center gap-2 sm:w-auto">
                <div class="relative flex-1 sm:w-64">
                    <label for="post-search" class="sr-only">Search posts</label>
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
                        id="post-search"
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search by title"
                        class="h-10 w-full rounded-lg border border-[#E8E8EC] bg-white pl-9 pr-3 text-[14px] text-[#171717] placeholder:text-[#A3A3A3] transition-colors duration-150 focus:border-[#5038F5] focus:outline-none focus:ring-2 focus:ring-[#5038F5]/15"
                    >
                </div>

                <button
                    type="submit"
                    class="h-10 shrink-0 rounded-lg bg-[#5038F5] px-4 text-[14px] font-medium text-white transition-colors duration-150 hover:bg-[#4028E0] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#5038F5]/40"
                >
                    Search
                </button>

                @if (request()->filled('search'))
                    <a
                        href="{{ route('reader.posts.index') }}"
                        class="inline-flex h-10 shrink-0 items-center rounded-lg border border-[#E8E8EC] bg-white px-3.5 text-[14px] font-medium text-[#525252] transition-colors duration-150 hover:bg-[#F5F5F8] hover:text-[#171717] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#5038F5]/40"
                    >
                        Reset
                    </a>
                @endif
            </form>
        </header>

        @if ($posts->isNotEmpty())
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($posts as $post)
                    <x-reader.article-card :post="$post" />
                @endforeach
            </div>

            @if ($posts->hasPages())
                <div class="pt-2">
                    {{ $posts->links('reader.partials.pagination') }}
                </div>
            @endif
        @else
            <div class="rounded-xl border border-dashed border-[#D4D4DD] bg-white px-6 py-14 text-center">
                <p class="text-[15px] font-medium text-[#171717]">No posts found</p>
                <p class="mt-1 text-[14px] text-[#737373]">
                    @if (request()->filled('search'))
                        No articles matched your search query
                    @else
                        Check back later for newly published articles
                    @endif
                </p>
                @if (request()->filled('search'))
                    <a
                        href="{{ route('reader.posts.index') }}"
                        class="mt-4 inline-flex items-center rounded-lg border border-[#E8E8EC] bg-white px-4 py-2 text-sm font-medium text-[#171717] transition-colors duration-150 hover:bg-[#F5F5F8]"
                    >
                        Clear search
                    </a>
                @endif
            </div>
        @endif
    </div>
@endsection
