@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <div class="mx-auto max-w-4xl">
        <a href="{{ route('reader.posts.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-indigo-600 transition hover:text-indigo-700">← Kembali ke tulisan</a>

        <article class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <span class="text-sm font-semibold text-indigo-600">{{ $post->category->name }}</span>
                    <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">{{ $post->title }}</h1>
                    <p class="mt-3 text-sm text-slate-500">
                        Ditulis oleh {{ $post->user->name }} · {{ $post->created_at->translatedFormat('d M Y') }} · {{ $post->comments_count }} komentar
                    </p>
                </div>

                <a
                    href="#comments"
                    class="inline-flex shrink-0 items-center justify-center rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                >
                    Lihat komentar
                </a>
            </div>

            @if (!empty($post->cover_image))
                <div class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
                    <img
                        src="{{ $post->cover_image }}"
                        alt="{{ $post->title }}"
                        class="aspect-[16/9] w-full object-cover"
                    >
                </div>
            @endif

            <div class="mt-8 border-t border-slate-100 pt-6">
                <div class="whitespace-pre-line break-words text-base leading-8 text-slate-700">{{ $post->content }}</div>
            </div>
        </article>

        <section id="comments" aria-labelledby="comments-heading" class="mt-8 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="flex items-baseline justify-between gap-4">
                <div>
                    <h2 id="comments-heading" class="text-xl font-bold text-slate-900">Komentar</h2>
                    <p class="mt-1 text-sm text-slate-600">{{ $post->comments_count }} komentar</p>
                </div>
            </div>

            @if (session('success'))
                <div role="status" class="sr-only">{{ session('message') }}</div>
            @endif

            @if ($errors->any())
                <div role="alert" class="mt-5 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                    <p class="font-semibold">Periksa kembali isian berikut:</p>
                    <ul class="mt-2 list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('reader.comments.store', $post) }}" class="mt-6 space-y-3" data-submit-loading>
                @csrf
                <label for="comment-content" class="block text-sm font-semibold text-slate-700">Tulis komentar</label>
                <textarea
                    id="comment-content"
                    name="content"
                    rows="4"
                    required
                    maxlength="500"
                    placeholder="Tulis tanggapan Anda tentang tulisan ini..."
                    class="w-full resize-y rounded-xl border border-slate-300 bg-white px-4 py-3 leading-7 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100"
                >{{ old('content') }}</textarea>
                <div class="flex items-center justify-between gap-4">
                    <span class="text-xs text-slate-500">Maksimal 500 karakter</span>
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-60"
                    >
                        Kirim komentar
                    </button>
                </div>
            </form>

            <div class="mt-8 divide-y divide-slate-100 border-t border-slate-100">
                @forelse ($post->comments as $comment)
                    <article class="py-5" data-comment-item>
                        <div class="flex items-start gap-3.5">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-indigo-50 text-xs font-semibold text-indigo-700">
                                {{ mb_substr($comment->user->name, 0, 1) }}
                            </span>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-baseline gap-x-2">
                                    <h3 class="text-sm font-semibold text-slate-900">{{ $comment->user->name }}</h3>
                                    <time datetime="{{ $comment->created_at->toIso8601String() }}" class="text-xs text-slate-500">
                                        {{ $comment->created_at->diffForHumans() }}
                                    </time>
                                </div>

                                <p class="mt-1.5 whitespace-pre-line text-sm leading-6 text-slate-700" data-comment-body>{{ $comment->content }}</p>

                                @if ($comment->user_id === request()->user()->id || request()->user()->role === \App\Enum\UserRole::ADMIN->value)
                                    <div class="mt-3 flex items-center gap-4" data-comment-actions>
                                        @if ($comment->user_id === request()->user()->id)
                                            <button
                                                type="button"
                                                data-edit-toggle
                                                class="text-xs font-semibold text-indigo-600 transition hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                            >
                                                Ubah
                                            </button>

                                            <form method="POST" action="{{ route('reader.comments.destroy', $comment) }}" data-confirm="Hapus komentar ini?">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    class="text-xs font-semibold text-red-600 transition hover:text-red-700 focus:outline-none focus:ring-2 focus:ring-red-500"
                                                >
                                                    Hapus
                                                </button>
                                            </form>
                                        @elseif (request()->user()->role === \App\Enum\UserRole::ADMIN->value)
                                            <form method="POST" action="{{ route('reader.comments.destroy', $comment) }}" data-confirm="Hapus komentar pengguna ini?">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    class="text-xs font-semibold text-red-600 transition hover:text-red-700 focus:outline-none focus:ring-2 focus:ring-red-500"
                                                >
                                                    Hapus komentar
                                                </button>
                                            </form>
                                        @endif
                                    </div>

                                    @if ($comment->user_id === request()->user()->id)
                                        <form
                                            method="POST"
                                            action="{{ route('reader.comments.update', $comment) }}"
                                            class="mt-3 hidden space-y-3"
                                            data-comment-edit-form
                                            data-submit-loading
                                        >
                                            @csrf
                                            @method('PUT')
                                            <label for="edit-comment-{{ $comment->id }}" class="sr-only">Ubah komentar</label>
                                            <textarea
                                                id="edit-comment-{{ $comment->id }}"
                                                name="content"
                                                rows="3"
                                                required
                                                maxlength="500"
                                                class="w-full resize-y rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm leading-6 text-slate-900 outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100"
                                            >{{ $comment->content }}</textarea>
                                            <div class="flex items-center gap-2">
                                                <button
                                                    type="submit"
                                                    class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-60"
                                                >
                                                    Simpan perubahan
                                                </button>
                                                <button
                                                    type="button"
                                                    data-edit-cancel
                                                    class="inline-flex items-center justify-center rounded-xl border border-slate-300 px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                                                >
                                                    Batal
                                                </button>
                                            </div>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="py-10 text-center text-sm text-slate-500">
                        Belum ada komentar. Jadilah yang pertama memberikan tanggapan.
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
                    submitBtn.textContent = 'Menyimpan...';
                }
            });
        });
    </script>
@endsection
