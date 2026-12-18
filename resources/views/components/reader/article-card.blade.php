@props(['post'])

<article class="group flex flex-col overflow-hidden rounded-xl border border-[#E8E8EC] bg-white transition-colors duration-150 hover:border-[#D0D0D8]">
    <a href="{{ route('reader.posts.show', $post) }}" class="block focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#5038F5]/40">
        <x-reader.thumbnail :post="$post" />
    </a>

    <div class="flex flex-1 flex-col p-5">
        <div class="flex items-center gap-2 text-xs text-[#737373]">
            <span class="font-medium text-[#5038F5]">{{ $post->category->name }}</span>
            <span aria-hidden="true">&middot;</span>
            <time datetime="{{ $post->created_at->toDateString() }}" class="tabular-nums">
                {{ $post->created_at->format('M j, Y') }}
            </time>
        </div>

        <h3 class="mt-2.5 text-[19px] font-semibold leading-[1.35] tracking-[-0.01em] text-[#171717]">
            <a href="{{ route('reader.posts.show', $post) }}" class="rounded transition-colors duration-150 hover:text-[#5038F5] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#5038F5]/40">
                {{ $post->title }}
            </a>
        </h3>

        <p class="mt-2 line-clamp-2 text-[14px] leading-[1.6] text-[#737373]">
            {{ \App\Helper\TextHelper::excerptWordsByLength($post->content, 130) }}
        </p>

        <div class="mt-auto flex items-center justify-between gap-3 border-t border-[#F0F0F4] pt-4">
            <div class="min-w-0 truncate text-xs text-[#737373]">
                <span class="font-medium text-[#404040]">{{ $post->user->name }}</span>
                <span aria-hidden="true" class="mx-1">&middot;</span>
                <span class="tabular-nums">{{ $post->comments_count }} {{ Str::plural('comment', $post->comments_count) }}</span>
            </div>

            <a
                href="{{ route('reader.posts.show', $post) }}"
                class="inline-flex shrink-0 items-center gap-1 rounded-md px-2 py-1 text-[13px] font-medium text-[#5038F5] transition-colors duration-150 hover:bg-[#5038F5]/[0.06] hover:text-[#4028E0] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#5038F5]/40"
            >
                Read article
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14" />
                    <path d="m12 5 7 7-7 7" />
                </svg>
            </a>
        </div>
    </div>
</article>
