@extends('layouts.app')

@section('title', $post->title . ' — Readspace')

@section('content')
    <div class="mx-auto max-w-[740px]">
        <nav aria-label="Breadcrumb" class="mb-6">
            <a
                href="{{ route('reader.posts.index') }}"
                class="inline-flex items-center gap-1.5 rounded text-[14px] font-medium text-[#737373] transition-colors duration-150 hover:text-[#171717] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#5038F5]/40"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M19 12H5" />
                    <path d="m12 19-7-7 7-7" />
                </svg>
                Back to articles
            </a>
        </nav>

        <article>
            <header class="border-b border-[#E8E8EC] pb-6">
                <div class="flex items-center gap-2 text-xs text-[#737373]">
                    <span class="font-medium text-[#5038F5]">{{ $post->category->name }}</span>
                    <span aria-hidden="true">&middot;</span>
                    <time datetime="{{ $post->created_at->toDateString() }}" class="tabular-nums">
                        {{ $post->created_at->format('F j, Y') }}
                    </time>
                </div>

                <h1 class="mt-3 text-[28px] font-semibold leading-[1.2] tracking-[-0.02em] text-[#171717] sm:text-[34px]">
                    {{ $post->title }}
                </h1>

                <div class="mt-5 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full border border-[#E8E8EC] bg-[#F5F5F8] text-xs font-medium text-[#171717]">
                            {{ mb_substr($post->user->name, 0, 1) }}
                        </span>
                        <div>
                            <p class="text-[14px] font-medium text-[#171717]">{{ $post->user->name }}</p>
                            <p class="text-xs tabular-nums text-[#737373]">
                                {{ $post->comments_count }} {{ Str::plural('comment', $post->comments_count) }}
                            </p>
                        </div>
                    </div>

                    <a
                        href="#comments"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-[#E8E8EC] bg-white px-3 py-1.5 text-xs font-medium text-[#525252] transition-colors duration-150 hover:bg-[#F5F5F8] hover:text-[#171717] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#5038F5]/40"
                    >
                        <svg class="h-3.5 w-3.5 text-[#737373]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                        </svg>
                        Jump to comments
                    </a>
                </div>
            </header>

            @if (!empty($post->cover_image))
                <div class="mt-6 overflow-hidden rounded-xl border border-[#E8E8EC] bg-[#F5F5F8]">
                    <img
                        src="{{ $post->cover_image }}"
                        alt="{{ $post->title }}"
                        class="aspect-[16/9] w-full object-cover"
                    >
                </div>
            @endif

            <div class="mt-8 max-w-[68ch] whitespace-pre-line [font-family:var(--font-editorial)] text-[18px] leading-[1.8] text-[#262626]">
                {{ $post->content }}
            </div>
        </article>

        <section id="comments" aria-labelledby="comments-heading" class="mt-12 border-t border-[#E8E8EC] pt-8">
            <div class="flex items-baseline justify-between">
                <h2 id="comments-heading" class="text-[20px] font-semibold tracking-[-0.015em] text-[#171717]">
                    Comments
                    <span class="ml-1 text-[15px] font-normal tabular-nums text-[#737373]">({{ $post->comments_count }})</span>
                </h2>
            </div>

            @if (session('success'))
                <div role="status" class="mt-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-[14px] text-emerald-800">
                    {{ session('message') }}
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('reader.comments.store', $post) }}"
                class="mt-5 space-y-3"
                data-submit-loading
            >
                @csrf
                <label for="comment-content" class="block text-[13px] font-medium text-[#525252]">
                    Add a comment
                </label>
                <textarea
                    id="comment-content"
                    name="content"
                    rows="3"
                    required
                    maxlength="500"
                    placeholder="Share your thoughts on this article"
                    class="w-full rounded-xl border border-[#E8E8EC] bg-white p-3.5 text-[15px] leading-6 text-[#171717] placeholder:text-[#A3A3A3] transition-colors duration-150 focus:border-[#5038F5] focus:outline-none focus:ring-2 focus:ring-[#5038F5]/15"
                >{{ old('content') }}</textarea>
                @error('content')
                    <p class="text-[13px] text-red-600">{{ $message }}</p>
                @enderror

                <div class="flex items-center justify-between gap-4">
                    <span class="text-xs text-[#737373]">Maximum 500 characters</span>
                    <button
                        type="submit"
                        class="inline-flex h-9 items-center rounded-lg bg-[#5038F5] px-4 text-[14px] font-medium text-white transition-colors duration-150 hover:bg-[#4028E0] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#5038F5]/40 disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        Submit comment
                    </button>
                </div>
            </form>

            <div class="mt-8 divide-y divide-[#E8E8EC] border-t border-[#E8E8EC]">
                @forelse ($post->comments as $comment)
                    <article class="py-5" data-comment-item>
                        <div class="flex items-start gap-3.5">
                            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full border border-[#E8E8EC] bg-[#F5F5F8] text-xs font-medium text-[#525252]">
                                {{ mb_substr($comment->user->name, 0, 1) }}
                            </span>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-baseline gap-x-2 gap-y-0.5">
                                    <h3 class="text-[14px] font-medium text-[#171717]">{{ $comment->user->name }}</h3>
                                    <time datetime="{{ $comment->created_at->toIso8601String() }}" class="text-xs text-[#737373]">
                                        {{ $comment->created_at->diffForHumans() }}
                                    </time>
                                </div>

                                <p class="mt-1.5 whitespace-pre-line text-[15px] leading-[1.6] text-[#404040]" data-comment-body>
                                    {{ $comment->content }}
                                </p>

                                @if ($comment->user_id === request()->user()->id)
                                    <div class="mt-2.5 flex items-center gap-4" data-comment-actions>
                                        <button
                                            type="button"
                                            data-edit-toggle
                                            class="rounded text-xs font-medium text-[#525252] transition-colors duration-150 hover:text-[#5038F5] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#5038F5]/40"
                                        >
                                            Edit
                                        </button>

                                        <form method="POST" action="{{ route('reader.comments.destroy', $comment) }}" data-confirm="Delete this comment?">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="rounded text-xs font-medium text-[#737373] transition-colors duration-150 hover:text-red-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500/40"
                                            >
                                                Delete
                                            </button>
                                        </form>
                                    </div>

                                    <form
                                        method="POST"
                                        action="{{ route('reader.comments.update', $comment) }}"
                                        class="mt-3 hidden space-y-2.5"
                                        data-comment-edit-form
                                        data-submit-loading
                                    >
                                        @csrf
                                        @method('PUT')
                                        <label for="edit-comment-{{ $comment->id }}" class="sr-only">Edit comment</label>
                                        <textarea
                                            id="edit-comment-{{ $comment->id }}"
                                            name="content"
                                            rows="2"
                                            required
                                            maxlength="500"
                                            class="w-full rounded-lg border border-[#E8E8EC] bg-white p-3 text-[14px] leading-6 text-[#171717] transition-colors duration-150 focus:border-[#5038F5] focus:outline-none focus:ring-2 focus:ring-[#5038F5]/15"
                                        >{{ $comment->content }}</textarea>
                                        <div class="flex items-center gap-2">
                                            <button
                                                type="submit"
                                                class="inline-flex h-8 items-center rounded-lg bg-[#5038F5] px-3 text-xs font-medium text-white transition-colors duration-150 hover:bg-[#4028E0] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#5038F5]/40 disabled:opacity-60"
                                            >
                                                Save
                                            </button>
                                            <button
                                                type="button"
                                                data-edit-cancel
                                                class="inline-flex h-8 items-center rounded-lg border border-[#E8E8EC] bg-white px-3 text-xs font-medium text-[#525252] transition-colors duration-150 hover:bg-[#F5F5F8] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#5038F5]/40"
                                            >
                                                Cancel
                                            </button>
                                        </div>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="py-10 text-center text-[14px] text-[#737373]">
                        No comments yet. Start the discussion above
                    </p>
                @endforelse
            </div>
        </section>
    </div>

    <script>
        document.querySelectorAll('[data-comment-item]').forEach((item) => {
            const toggleBtn = item.querySelector('[data-edit-toggle]');
            const cancelBtn = item.querySelector('[data-edit-cancel]');
            const body = item.querySelector('[data-comment-body]');
            const actions = item.querySelector('[data-comment-actions]');
            const form = item.querySelector('[data-comment-edit-form]');

            if (!toggleBtn || !cancelBtn || !body || !actions || !form) {
                return;
            }

            toggleBtn.addEventListener('click', () => {
                body.classList.add('hidden');
                actions.classList.add('hidden');
                form.classList.remove('hidden');
                form.querySelector('textarea')?.focus();
            });

            cancelBtn.addEventListener('click', () => {
                form.classList.add('hidden');
                body.classList.remove('hidden');
                actions.classList.remove('hidden');
            });
        });

        document.querySelectorAll('form[data-submit-loading]').forEach((form) => {
            form.addEventListener('submit', () => {
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Saving...';
                }
            });
        });
    </script>
@endsection
