@extends('layouts.app')

@section('title', 'Profile')

@section('content')
    @php
        $user = request()->user();
        $action = $updateRoute ?? route('profile.update');
    @endphp

    <div class="mx-auto max-w-2xl">
        <div class="mb-8">
            <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">Profile</h1>
            <p class="mt-2 text-slate-600">Kelola informasi akun Anda.</p>
        </div>

        @if (session('success'))
            <div role="status" class="sr-only">{{ session('message') }}</div>
        @endif

        @if ($errors->any())
            <div role="alert" class="mb-6 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                <p class="font-semibold">Periksa kembali isian berikut:</p>
                <ul class="mt-2 list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ $action }}"
            class="space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8" data-profile-form>
            @csrf
            @method('PUT')

            <div class="flex items-center gap-4 border-b border-slate-100 pb-6">
                <span
                    class="grid h-14 w-14 shrink-0 place-items-center rounded-full bg-indigo-50 text-indigo-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-full w-full" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M0 0h24v24H0z" fill="none" />
                        <path fill="currentColor"
                            d="M9.175 10.825Q8 9.65 8 8t1.175-2.825T12 4t2.825 1.175T16 8t-1.175 2.825T12 12t-2.825-1.175M4 20v-2.8q0-.85.438-1.562T5.6 14.55q1.55-.775 3.15-1.162T12 13t3.25.388t3.15 1.162q.725.375 1.163 1.088T20 17.2V20z" />
                    </svg>

                </span>
                <div class="min-w-0 flex-1">
                    <p class="truncate font-semibold text-slate-900">{{ $user->name }}</p>
                    <div class="mt-1 flex items-center gap-2">
                        <span
                            class="inline-flex items-center rounded-lg bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700">
                            {{ ucfirst(strtolower($user->role)) }}
                        </span>
                        <span class="truncate text-sm text-slate-500">{{ $user->email }}</span>
                    </div>
                </div>
            </div>

            <div class="space-y-2">
                <label for="name" class="block text-sm font-semibold text-slate-700">Nama lengkap</label>
                <input id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="60"
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
            </div>

            <div class="space-y-2">
                <label for="email" class="block text-sm font-semibold text-slate-700">Alamat email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required
                    maxlength="60"
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
                <button type="submit"
                    class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-60">
                    Simpan perubahan
                </button>
            </div>
        </form>
    </div>

    <script>
        document.querySelector('[data-profile-form]')?.addEventListener('submit', function() {
            const btn = this.querySelector('button[type="submit"]');
            if (btn) {
                btn.disabled = true;
                btn.textContent = 'Menyimpan...';
            }
        });
    </script>
@endsection
