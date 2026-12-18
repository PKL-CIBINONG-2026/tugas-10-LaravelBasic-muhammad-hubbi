@props(['post'])

@php
    $coverImage = $post->cover_image ?? null;
@endphp

<div class="relative aspect-[16/9] w-full overflow-hidden border-b border-slate-200 bg-slate-50">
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
                <span class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500">
                    <span class="h-1.5 w-1.5 rounded-full bg-indigo-600"></span>
                    {{ $post->category->name }}
                </span>
                <svg class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H19a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1H6.5a1 1 0 0 1 0-5H20" />
                </svg>
            </div>
            <div class="space-y-2">
                <div class="h-px w-3/4 bg-slate-200"></div>
                <div class="h-px w-1/2 bg-slate-200"></div>
            </div>
        </div>
    @endif
</div>
