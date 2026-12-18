@props(['post', 'featured' => false])

@php
    $readingMinutes = max(1, (int) ceil(str_word_count(strip_tags($post->content)) / 200));
@endphp

<article @class([
    'group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-indigo-200',
    'md:p-8' => $featured,
])>
    <a href="{{ route('reader.posts.show', $post) }}" class="absolute inset-0 z-0 rounded-2xl focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500" aria-label="Baca {{ $post->title }}"></a>

    <div @class([
        'relative z-10 pointer-events-none',
        'grid gap-6 md:grid-cols-[minmax(0,1fr)_13rem] md:items-start md:gap-8' => $featured && !empty($post->cover_image),
    ])>
    <div>
        <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">{{ $post->category->name }}</p>
        <h3 @class([
            'mt-2 font-bold tracking-tight text-slate-900 transition group-hover:text-indigo-600',
            'text-2xl sm:text-3xl' => $featured,
            'text-xl' => !$featured,
        ])>{{ $post->title }}</h3>

        <p @class([
            'mt-3 text-slate-600',
            'line-clamp-3 text-base leading-7' => $featured,
            'line-clamp-2 text-sm leading-6' => !$featured,
        ])>
            {{ \App\Helper\TextHelper::excerptWordsByLength($post->content, 130) }}
        </p>

        <div class="mt-5 flex flex-wrap gap-x-2 gap-y-1 text-xs text-slate-500">
            <span>{{ $post->user->name }}</span>
            <span aria-hidden="true">·</span>
            <time datetime="{{ $post->created_at->toDateString() }}">{{ $post->created_at->format('d M Y') }}</time>
            <span aria-hidden="true">·</span>
            <span>{{ $readingMinutes }} menit baca</span>
            <span aria-hidden="true">·</span>
            <span>{{ $post->comments_count }} komentar</span>
        </div>
    </div>

    @if ($featured && !empty($post->cover_image))
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
            <img src="{{ $post->cover_image }}" alt="" class="aspect-[4/3] w-full object-cover">
        </div>
    @endif
    </div>
</article>
