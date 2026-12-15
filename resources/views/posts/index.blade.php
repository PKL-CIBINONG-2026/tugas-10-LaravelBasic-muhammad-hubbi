@extends('layouts.app')
@section('title', 'Post')

@section('content')
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">Post</h1>
            <p class="mt-2 text-slate-600">Kelola post untuk mengatur tulisan Anda.</p>
        </div>
        <a href="{{ route('posts.create') }}"
            class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Tambah
            post</a>
    </div>

    @if (session('success'))
        <div role="status" class="sr-only">{{ session('message') }}</div>
    @endif

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-lg divide-y divide-slate-200 text-left">
                <thead class="bg-slate-50">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Nama
                        </th>
                        <th scope="col" class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Isi
                        </th>
                        <th scope="col" class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($posts as $post)
                        <tr class="transition hover:bg-slate-50">
                            <td class="px-6 py-4 font-semibold text-slate-900">{{ $post->title }}</td>
                            <td class="px-6 py-4 text-sm leading-6 text-slate-600">{{ App\Helper\TextHelper::excerptWordsByLength($post->content, 50) ?: '-' }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <a aria-label="Ubah post {{ $post->title }}"
                                        href="{{ route('posts.edit', $post) }}"
                                        class="rounded-lg p-2 text-indigo-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24">
                                            <path d="M0 0h24v24H0z" fill="none" />
                                            <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2">
                                                <path
                                                    d="m16.475 5.408l2.117 2.117m-.756-3.982L12.109 9.27a2.1 2.1 0 0 0-.58 1.082L11 13l2.648-.53c.41-.082.786-.283 1.082-.579l5.727-5.727a1.853 1.853 0 1 0-2.621-2.621" />
                                                <path d="M19 15v3a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h3" />
                                            </g>
                                        </svg>
                                    </a>
                                    <form action="{{ route('posts.destroy', $post) }}" method="POST"
                                        data-confirm="Hapus post ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" aria-label="Hapus post {{ $post->title }}"
                                            class="rounded-lg p-2 text-red-600"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24">
                                                <path d="M0 0h24v24H0z" fill="none" />
                                                <path fill="none" stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2"
                                                    d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1M6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1z" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-12 text-center">
                                <p class="font-semibold text-slate-800">Belum ada kategori</p>
                                <p class="mt-1 text-sm text-slate-500">Tambahkan kategori pertama untuk mulai mengatur tulisan.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </section>
@endsection
