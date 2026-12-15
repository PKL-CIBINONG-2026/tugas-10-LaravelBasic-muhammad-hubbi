<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <div class="min-h-screen md:flex">
        <aside class="border-b border-slate-200 bg-white p-4 md:min-h-screen md:w-64 md:border-b-0 md:border-r md:p-6">
            <nav aria-label="Navigasi utama" class="mt-6 flex gap-2 md:flex-col">
                <a href="{{ route('posts.index') }}" 
                    @class(['rounded-xl px-4 py-3 text-sm font-semibold', 'bg-indigo-50 text-indigo-700' => request()->routeIs('posts.*'), 'text-slate-600 hover:bg-slate-50' => !request()->routeIs('posts.*')])>
                    Tulisan
                </a>
                <a href="{{ route('categories.index') }}" 
                    @class(['rounded-xl px-4 py-3 text-sm font-semibold', 'bg-indigo-50 text-indigo-700' => request()->routeIs('categories.*'), 'text-slate-600 hover:bg-slate-50' => !request()->routeIs('categories.*')])>
                    Kategori
                </a>
            </nav>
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