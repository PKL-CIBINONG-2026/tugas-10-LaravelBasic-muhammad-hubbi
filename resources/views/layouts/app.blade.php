<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <div class="min-h-screen md:flex">
        <aside
            class="border-b border-slate-200 bg-white p-4 md:sticky md:top-0 md:flex md:h-screen md:w-64 md:shrink-0 md:flex-col md:overflow-y-auto md:border-b-0 md:border-r md:p-6">
            <div class="mb-6 rounded-xl bg-slate-50 px-4 py-3">
                <p class="mt-1 truncate text-sm font-semibold text-slate-900">{{ request()->user()->name }}</p>
            </div>
            <nav aria-label="Navigasi utama" class="mt-6 flex gap-2 md:flex-col">

                @if (request()->user()->role == \App\Enum\UserRole::EDITOR->value)
                    <a href="{{ route('posts.index') }}" @class([
                        'rounded-xl px-4 py-3 text-sm font-semibold',
                        'bg-indigo-50 text-indigo-700' => request()->routeIs('posts.*'),
                        'text-slate-600 hover:bg-slate-50' => !request()->routeIs('posts.*'),
                    ])>
                        Tulisan
                    </a>
                    <a href="{{ route('imports.index') }}" @class([
                        'rounded-xl px-4 py-3 text-sm font-semibold',
                        'bg-indigo-50 text-indigo-700' => request()->routeIs('imports.*'),
                        'text-slate-600 hover:bg-slate-50' => !request()->routeIs('imports.*'),
                    ])>Import CSV</a>
                @endif

                @if (request()->user()->role == \App\Enum\UserRole::ADMIN->value)
                    <a href="{{ route('posts.index') }}" @class([
                        'rounded-xl px-4 py-3 text-sm font-semibold',
                        'bg-indigo-50 text-indigo-700' => request()->routeIs('posts.*'),
                        'text-slate-600 hover:bg-slate-50' => !request()->routeIs('posts.*'),
                    ])>
                        Tulisan
                    </a>
                    <a href="{{ route('categories.index') }}" @class([
                        'rounded-xl px-4 py-3 text-sm font-semibold',
                        'bg-indigo-50 text-indigo-700' => request()->routeIs('categories.*'),
                        'text-slate-600 hover:bg-slate-50' => !request()->routeIs('categories.*'),
                    ])>
                        Kategori
                    </a>
                    <a href="{{ route('imports.index') }}" @class([
                        'rounded-xl px-4 py-3 text-sm font-semibold',
                        'bg-indigo-50 text-indigo-700' => request()->routeIs('imports.*'),
                        'text-slate-600 hover:bg-slate-50' => !request()->routeIs('imports.*'),
                    ])>Import CSV</a>
                @endif
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="mt-6 md:mt-auto">
                @csrf
                <button type="submit"
                    class="w-full rounded-xl px-4 py-3 text-left text-sm font-semibold text-red-600 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-500">
                    Logout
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
