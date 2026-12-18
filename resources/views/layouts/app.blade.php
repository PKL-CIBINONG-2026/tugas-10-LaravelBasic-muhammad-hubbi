@php
    $user = request()->user();
    $isReader = $user && $user->role === \App\Enum\UserRole::READER->value;
@endphp
<!DOCTYPE html>
<html lang="{{ $isReader ? 'en' : 'id' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Konten')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body @class([
    'min-h-screen antialiased',
    'bg-[#FAFAFC] text-[#171717] [font-family:var(--font-reader)]' => $isReader,
    'bg-slate-50 text-slate-900' => !$isReader,
])>
    @if ($isReader)
        @php
            $readerNav = [
                [
                    'route' => 'reader.dashboard',
                    'pattern' => 'reader.dashboard',
                    'label' => 'Dashboard',
                    'icon' => '<rect x="3" y="3" width="7" height="7" rx="1.5" /><rect x="14" y="3" width="7" height="7" rx="1.5" /><rect x="3" y="14" width="7" height="7" rx="1.5" /><rect x="14" y="14" width="7" height="7" rx="1.5" />',
                ],
                [
                    'route' => 'reader.posts.index',
                    'pattern' => 'reader.posts.*',
                    'label' => 'Explore Posts',
                    'icon' => '<path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H19a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1H6.5a1 1 0 0 1 0-5H20" />',
                ],
                [
                    'route' => 'reader.comments.index',
                    'pattern' => 'reader.comments.*',
                    'label' => 'My Comments',
                    'icon' => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />',
                ],
                [
                    'route' => 'reader.profile',
                    'pattern' => 'reader.profile*',
                    'label' => 'Profile',
                    'icon' => '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" /><circle cx="12" cy="7" r="4" />',
                ],
            ];
        @endphp
        <div class="min-h-screen md:flex">
            <aside class="border-b border-[#E8E8EC] bg-white md:sticky md:top-0 md:flex md:h-screen md:w-64 md:shrink-0 md:flex-col md:border-b-0 md:border-r">
                <div class="flex items-center justify-between px-4 py-3.5 md:px-5 md:pt-6 md:pb-5">
                    <a href="{{ route('reader.dashboard') }}" class="flex items-center gap-3 rounded-lg py-1 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#5038F5]/40">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-[#5038F5] text-sm font-semibold text-white">R</span>
                        <span class="min-w-0">
                            <span class="block text-[15px] font-semibold leading-tight text-[#171717]">Readspace</span>
                            <span class="block text-xs text-[#737373]">Your reading room</span>
                        </span>
                    </a>

                    <button
                        type="button"
                        id="reader-nav-toggle"
                        aria-expanded="false"
                        aria-controls="reader-nav-drawer"
                        aria-label="Toggle navigation"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-[#E8E8EC] text-[#525252] transition-colors duration-150 hover:bg-[#F5F5F8] hover:text-[#171717] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#5038F5]/40 md:hidden"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="4" x2="20" y1="7" y2="7" />
                            <line x1="4" x2="20" y1="12" y2="12" />
                            <line x1="4" x2="20" y1="17" y2="17" />
                        </svg>
                    </button>
                </div>

                <div id="reader-nav-drawer" class="hidden border-t border-[#E8E8EC] px-3 pb-4 pt-3 md:flex md:flex-1 md:flex-col md:overflow-y-auto md:border-t-0 md:px-4 md:pb-5 md:pt-1">
                    <nav aria-label="Main navigation" class="space-y-1">
                        @foreach ($readerNav as $item)
                            @php $active = request()->routeIs($item['pattern']); @endphp
                            <a
                                href="{{ route($item['route']) }}"
                                @if ($active) aria-current="page" @endif
                                @class([
                                    'flex h-9 items-center gap-2.5 rounded-lg px-3 text-[14px] transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#5038F5]/40',
                                    'bg-[#5038F5]/[0.08] font-medium text-[#5038F5]' => $active,
                                    'font-normal text-[#525252] hover:bg-[#F5F5F8] hover:text-[#171717]' => !$active,
                                ])
                            >
                                <svg
                                    @class(['h-4 w-4 shrink-0', 'text-[#5038F5]' => $active, 'text-[#737373]' => !$active])
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >
                                    {!! $item['icon'] !!}
                                </svg>
                                <span class="truncate">{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    </nav>

                    <div class="mt-4 border-t border-[#E8E8EC] pt-4 md:mt-auto">
                        <div class="mb-2 flex items-center gap-2.5 px-3 py-1">
                            <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-[#F5F5F8] text-xs font-medium text-[#525252] border border-[#E8E8EC]">
                                {{ mb_substr($user->name, 0, 1) }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-[13px] font-medium text-[#171717]">{{ $user->name }}</p>
                                <p class="text-[11px] text-[#737373]">Reader</p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="flex h-9 w-full items-center gap-2.5 rounded-lg px-3 text-[14px] font-normal text-[#737373] transition-colors duration-150 hover:bg-red-50 hover:text-red-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500/40"
                            >
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                    <polyline points="16 17 21 12 16 7" />
                                    <line x1="21" x2="9" y1="12" y2="12" />
                                </svg>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            <main class="min-w-0 flex-1 px-4 py-6 sm:px-6 lg:px-10 lg:py-8">
                @yield('content')
            </main>
        </div>

        <script>
            document.getElementById('reader-nav-toggle')?.addEventListener('click', function() {
                const drawer = document.getElementById('reader-nav-drawer');
                if (!drawer) {
                    return;
                }
                const expanded = this.getAttribute('aria-expanded') === 'true';
                this.setAttribute('aria-expanded', expanded ? 'false' : 'true');
                drawer.classList.toggle('hidden');
            });
        </script>
    @else
        <div class="min-h-screen md:flex">
            <aside
                class="border-b border-slate-200 bg-white p-4 md:sticky md:top-0 md:flex md:h-screen md:w-64 md:shrink-0 md:flex-col md:overflow-y-auto md:border-b-0 md:border-r md:p-6">
                <div class="mb-6 rounded-xl bg-slate-50 px-4 py-3">
                    <p class="mt-1 truncate text-sm font-semibold text-slate-900">{{ $user->name }}</p>
                </div>
                <nav aria-label="Navigasi utama" class="mt-6 flex gap-2 md:flex-col">
                    @if ($user->role == \App\Enum\UserRole::EDITOR->value)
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

                    @if ($user->role == \App\Enum\UserRole::ADMIN->value)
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
    @endif

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: '{{ $isReader ? 'Success' : 'Berhasil' }}',
                text: @json(session('message')),
                confirmButtonColor: '{{ $isReader ? '#5038F5' : '#4f46e5' }}',
            });
        </script>
    @endif
    <script>
        document.querySelectorAll('form[data-confirm]').forEach((form) => {
            form.addEventListener('submit', async (event) => {
                event.preventDefault();

                const result = await Swal.fire({
                    icon: 'warning',
                    title: '{{ $isReader ? 'Confirm deletion' : 'Konfirmasi penghapusan' }}',
                    text: form.dataset.confirm,
                    showCancelButton: true,
                    confirmButtonText: '{{ $isReader ? 'Delete' : 'Ya, hapus' }}',
                    cancelButtonText: '{{ $isReader ? 'Cancel' : 'Batal' }}',
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#737373',
                });

                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    </script>
</body>

</html>
