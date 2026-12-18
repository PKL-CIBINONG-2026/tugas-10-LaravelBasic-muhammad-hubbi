@extends('layouts.app')

@section('title', 'Profile — Readspace')

@section('content')
    @php
        $user = request()->user();
    @endphp

    <div class="mx-auto max-w-[600px] space-y-6">
        <header class="border-b border-[#E8E8EC] pb-6">
            <h1 class="text-[26px] font-semibold leading-[1.2] tracking-[-0.02em] text-[#171717] sm:text-[28px]">
                Profile
            </h1>
            <p class="mt-1.5 text-[14px] text-[#737373]">
                Manage your account information
            </p>
        </header>

        @if (session('success'))
            <div role="status" class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-[14px] text-emerald-800">
                {{ session('message') }}
            </div>
        @endif

        <form
            method="POST"
            action="{{ route('reader.profile.update') }}"
            class="space-y-5 rounded-xl border border-[#E8E8EC] bg-white p-6"
            data-profile-form
        >
            @csrf
            @method('PUT')

            <div class="flex items-center gap-4 border-b border-[#E8E8EC] pb-5">
                <span class="grid h-12 w-12 shrink-0 place-items-center rounded-full border border-[#E8E8EC] bg-[#F5F5F8] text-base font-semibold text-[#171717]">
                    {{ mb_substr($user->name, 0, 1) }}
                </span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-[15px] font-semibold text-[#171717]">{{ $user->name }}</p>
                    <div class="mt-1 flex items-center gap-2">
                        <span class="inline-flex items-center rounded-md border border-[#E8E8EC] bg-[#F5F5F8] px-2 py-0.5 text-xs font-medium text-[#525252]">
                            Reader
                        </span>
                        <span class="truncate text-xs text-[#737373]">{{ $user->email }}</span>
                    </div>
                </div>
            </div>

            <div>
                <label for="name" class="mb-1.5 block text-[13px] font-medium text-[#171717]">Full name</label>
                <input
                    id="name"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    required
                    maxlength="60"
                    class="h-10 w-full rounded-lg border border-[#E8E8EC] bg-white px-3.5 text-[14px] text-[#171717] transition-colors duration-150 focus:border-[#5038F5] focus:outline-none focus:ring-2 focus:ring-[#5038F5]/15"
                >
                @error('name')
                    <p class="mt-1.5 text-[13px] text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="mb-1.5 block text-[13px] font-medium text-[#171717]">Email address</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    required
                    maxlength="60"
                    class="h-10 w-full rounded-lg border border-[#E8E8EC] bg-white px-3.5 text-[14px] text-[#171717] transition-colors duration-150 focus:border-[#5038F5] focus:outline-none focus:ring-2 focus:ring-[#5038F5]/15"
                >
                @error('email')
                    <p class="mt-1.5 text-[13px] text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="border-t border-[#E8E8EC] pt-4">
                <button
                    type="submit"
                    class="inline-flex h-10 items-center rounded-lg bg-[#5038F5] px-4 text-[14px] font-medium text-white transition-colors duration-150 hover:bg-[#4028E0] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#5038F5]/40 disabled:opacity-60"
                >
                    Save changes
                </button>
            </div>
        </form>
    </div>

    <script>
        document.querySelector('[data-profile-form]')?.addEventListener('submit', function() {
            const btn = this.querySelector('button[type="submit"]');
            if (btn) {
                btn.disabled = true;
                btn.textContent = 'Saving...';
            }
        });
    </script>
@endsection
