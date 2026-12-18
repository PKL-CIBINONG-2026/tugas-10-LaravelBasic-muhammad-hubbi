@php
    $user = request()->user();
    $navItems = match ($user?->role) {
        \App\Enum\UserRole::EDITOR->value => [
            ['route' => 'posts.index', 'pattern' => 'posts.*', 'label' => 'Tulisan'],
            ['route' => 'imports.index', 'pattern' => 'imports.*', 'label' => 'Import CSV'],
            ['route' => 'profile.edit', 'pattern' => 'profile.*', 'label' => 'Profil'],
        ],
        \App\Enum\UserRole::ADMIN->value => [
            ['route' => 'posts.index', 'pattern' => 'posts.*', 'label' => 'Tulisan'],
            ['route' => 'categories.index', 'pattern' => 'categories.*', 'label' => 'Kategori'],
            ['route' => 'imports.index', 'pattern' => 'imports.*', 'label' => 'Import CSV'],
            ['route' => 'profile.edit', 'pattern' => 'profile.*', 'label' => 'Profil'],
        ],
        \App\Enum\UserRole::READER->value => [
            ['route' => 'reader.dashboard', 'pattern' => 'reader.dashboard', 'label' => 'Beranda'],
            ['route' => 'reader.posts.index', 'pattern' => 'reader.posts.*', 'label' => 'Jelajahi Tulisan'],
            ['route' => 'reader.comments.index', 'pattern' => 'reader.comments.*', 'label' => 'Komentar Saya'],
            ['route' => 'reader.profile', 'pattern' => 'reader.profile*', 'label' => 'Profil'],
        ],
        default => [],
    };
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Konten')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <div class="min-h-screen md:flex">
        <aside
            class="border-b border-slate-200 bg-white p-4 md:sticky md:top-0 md:flex md:h-screen md:w-64 md:shrink-0 md:flex-col md:overflow-y-auto md:border-b-0 md:border-r md:p-6">
            <div class="mb-6 rounded-xl bg-slate-50 px-4 py-3">
                <p class="mt-1 truncate text-sm font-semibold text-slate-900">{{ $user->name }}</p>
            </div>
            <nav aria-label="Navigasi utama" class="mt-6 flex flex-wrap gap-2 md:flex-col">
                @foreach ($navItems as $item)
                    @php $active = request()->routeIs($item['pattern']); @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        @if ($active) aria-current="page" @endif
                        @class([
                            'rounded-xl px-4 py-3 text-sm font-semibold transition',
                            'bg-indigo-50 text-indigo-700' => $active,
                            'text-slate-600 hover:bg-slate-50' => !$active,
                        ])
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="mt-6 md:mt-auto">
                @csrf
                <button type="submit"
                    class="w-full rounded-xl px-4 py-3 text-left text-sm font-semibold text-red-600 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-500">
                    Keluar
                </button>
            </form>
        </aside>
        <main class="min-w-0 flex-1 px-4 py-8 sm:px-6 lg:px-10 lg:py-12">
            @yield('content')
        </main>
    </div>

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: @json(session('message')),
                confirmButtonColor: '#4f46e5',
            });
        </script>
    @endif
    <script>
        document.querySelectorAll('form[data-confirm]').forEach((form) => {
            form.addEventListener('submit', async (event) => {
                event.preventDefault();

                const result = await Swal.fire({
                    icon: 'warning',
                    title: 'Konfirmasi penghapusan',
                    text: form.dataset.confirm,
                    showCancelButton: true,
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#64748b',
                });

                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    </script>
</body>

</html>
