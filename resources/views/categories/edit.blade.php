@extends('layouts.app')

@section('title', 'Ubah Kategori')

@section('content')
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('categories.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-indigo-600 transition hover:text-indigo-700">← Kembali ke kategori</a>
        <div class="mb-8 mt-6">
            <h1 class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">Ubah kategori</h1>
            <p class="mt-2 text-slate-600">Isi detail kategori yang ingin diubah.</p>
        </div>

        @if ($errors->any())
            <div role="alert" class="mb-6 rounded-xl bg-red-600 p-4 text-sm text-rose-50">
                <p class="font-semibold">Periksa kembali isian berikut:</p>
                <ul class="mt-2 list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('categories.update', ['category'=>$category->id]) }}" method="post" class="space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            @method('PUT')
            @csrf
            <div class="space-y-2">
                <label for="name" class="block text-sm font-semibold text-slate-700">Nama kategori</label>
                <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required autocomplete="off" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 outline-none transition placeholder:text-slate-400 " placeholder="Contoh: Teknologi">
            </div>
            <div class="space-y-2">
                <label for="description" class="block text-sm font-semibold text-slate-700">Deskripsi <span class="font-normal text-slate-500">(opsional)</span></label>
                <textarea id="description" name="description" rows="4" class="w-full resize-y rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 outline-none transition placeholder:text-slate-400 " placeholder="Jelaskan kategori ini secara singkat">{{ old('description', $category->description) }}</textarea>
            </div>
            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
                <a href="{{ route('categories.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 ">Batal</a>
                <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 ">Simpan kategori</button>
            </div>
        </form>
    </div>
@endsection
