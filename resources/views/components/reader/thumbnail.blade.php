@props(['post'])

@php
    $coverImage = $post->cover_image ?? null;
@endphp

<div class="relative aspect-[16/9] w-full overflow-hidden border-b border-[#E8E8EC] bg-[#F5F5F8]">
    @if ($coverImage)
        <img
            src="{{ $coverImage }}"
            alt="{{ $post->title }}"
            class="h-full w-full object-cover"
            loading="lazy"
        >
    @else
        <div class="flex h-full w-full flex-col justify-between p-5" aria-hidden="true">
            <div class="flex items-center justify-between">
                <span class="inline-flex items-center gap-1.5 text-[11px] font-medium tracking-[0.01em] text-[#737373]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#5038F5]"></span>
                    {{ $post->category->name }}
                </span>
                <svg class="h-4 w-4 text-[#A3A3A3]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H19a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1H6.5a1 1 0 0 1 0-5H20" />
                </svg>
            </div>
            <div class="space-y-2">
                <div class="h-px w-3/4 bg-[#E4E4EA]"></div>
                <div class="h-px w-1/2 bg-[#E4E4EA]"></div>
            </div>
        </div>
    @endif
</div>
