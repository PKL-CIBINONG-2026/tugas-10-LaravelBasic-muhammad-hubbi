@extends('layouts.app')

@section('title', 'Kategori')

@section('content')
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">Kategori</h1>
            <p class="mt-2 text-slate-600">Kelola kategori untuk mengatur tulisan Anda.</p>
        </div>
        <a href="{{ route('categories.create') }}"
            class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Tambah
            kategori</a>
    </div>

    @if (session('success'))
        <div role="status" class="sr-only">{{ session('message') }}</div>
    @endif

    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form method="POST" action="{{ route('imports.store') }}" enctype="multipart/form-data" class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row" aria-label="Import kategori dari CSV">
            @csrf
            <input type="hidden" name="type" value="categories">
            <label for="category-csv" class="sr-only">Pilih file CSV kategori</label>
            <input id="category-csv" type="file" accept=".csv,text/csv" name="file" required
                class="block w-full min-w-0 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 sm:w-72">
            <button type="submit" class="inline-flex shrink-0 items-center justify-center rounded-xl bg-indigo-600 px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Import CSV</button>
        </form>
        <form id="searchForm" role="search" class="flex w-full flex-col gap-3 sm:w-full sm:max-w-xl sm:flex-row">
            <label for="searchInput" class="sr-only">Cari kategori</label>
            <div class="relative flex-1">
                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none">
                    <circle cx="10.8" cy="10.8" r="7.3" stroke="currentColor" stroke-width="1.8" />
                    <path d="m16.2 16.2 4.3 4.3" stroke="currentColor" stroke-linecap="round" stroke-width="1.8" />
                </svg>
                <input type="search" name="search" id="searchInput" value="{{ request('search') }}"
                    placeholder="Cari nama kategori..."
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 hover:border-slate-300 ">
            </div>
            <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                Cari kategori
            </button>
            @if (request()->filled('search'))
                <a href="{{ route('categories.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 transition hover:border-slate-300 hover:bg-slate-50 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    Reset
                </a>
            @endif
        </form>
        <script>
            document.getElementById('searchForm').addEventListener('submit', function(e) {
                e.preventDefault();

                const url = new URL(window.location.href);
                const keyword = document.getElementById('searchInput').value.trim();

                if (keyword) {
                    url.searchParams.set('search', keyword);
                } else {
                    url.searchParams.delete('search');
                }

                url.searchParams.delete('page');

                window.location.href = url.toString();
            });
        </script>

    </div>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-lg divide-y divide-slate-200 text-left">
                <thead class="bg-slate-50">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Nama
                        </th>
                        <th scope="col" class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Deskripsi</th>
                        <th scope="col" class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($categories as $category)
                        <tr class="transition hover:bg-slate-50">
                            <td class="px-6 py-4 font-semibold text-slate-900">{{ $category->name }}</td>
                            <td class="px-6 py-4 text-sm leading-6 text-slate-600">{{ $category->description ?: '-' }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <a aria-label="Lihat kategori {{ $category->name }}"
                                        href="{{ route('categories.show', $category) }}"
                                        class="rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-100">Lihat</a>
                                    <a aria-label="Ubah kategori {{ $category->name }}"
                                        href="{{ route('categories.edit', $category) }}"
                                        class="rounded-lg p-2 text-indigo-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em"
                                            viewBox="0 0 24 24">
                                            <path d="M0 0h24v24H0z" fill="none" />
                                            <g fill="none" stroke="currentColor" stroke-linecap="round"
                                                stroke-linejoin="round" stroke-width="2">
                                                <path
                                                    d="m16.475 5.408l2.117 2.117m-.756-3.982L12.109 9.27a2.1 2.1 0 0 0-.58 1.082L11 13l2.648-.53c.41-.082.786-.283 1.082-.579l5.727-5.727a1.853 1.853 0 1 0-2.621-2.621" />
                                                <path d="M19 15v3a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h3" />
                                            </g>
                                        </svg>
                                    </a>
                                    <form action="{{ route('categories.destroy', $category) }}" method="POST"
                                        data-confirm="Hapus kategori ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" aria-label="Hapus kategori {{ $category->name }}"
                                            class="rounded-lg p-2 text-red-600"><svg xmlns="http://www.w3.org/2000/svg"
                                                width="1em" height="1em" viewBox="0 0 24 24">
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
                                <p class="mt-1 text-sm text-slate-500">Tambahkan kategori pertama untuk mulai mengatur
                                    tulisan.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    @if ($categories->hasPages())
        <div class="mt-4">
            {{ $categories->links() }}
        </div>
    @endif
@endsection
