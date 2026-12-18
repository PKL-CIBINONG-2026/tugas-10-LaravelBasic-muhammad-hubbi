@extends('layouts.app')

@section('title', 'Detail Import')

@section('content')
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">Detail Import CSV</h1>
            <p class="mt-2 text-slate-600">{{ $import->type->value === 'categories' ? 'Kategori' : 'Post' }} ·
                {{ str_replace('_', ' ', ucfirst($import->status->value)) }}</p>
        </div>
        <a href="{{ route('imports.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">Kembali ke
            riwayat</a>
    </div>

    <section class="mb-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6"
        data-import-status-url="{{ route('imports.status', $import) }}" data-import-id="{{ $import->id }}">
        <div class="mb-5">
            <div class="mb-2 flex items-center justify-between gap-3 text-sm">
                <span class="font-medium text-slate-700">Progres import</span>
                <span id="import-progress-percent"
                    class="font-semibold text-indigo-700">{{ $import->status->value === 'completed' || $import->status->value === 'completed_with_errors' ? 100 : ($import->total_rows > 0 ? (int) floor(($import->processed_rows / $import->total_rows) * 100) : 0) }}%</span>
            </div>
            <div id="import-progress-track" role="progressbar" aria-label="Progres import CSV" aria-valuemin="0"
                aria-valuemax="100"
                aria-valuenow="{{ $import->status->value === 'completed' || $import->status->value === 'completed_with_errors' ? 100 : ($import->total_rows > 0 ? (int) floor(($import->processed_rows / $import->total_rows) * 100) : 0) }}"
                class="h-3 overflow-hidden rounded-full bg-slate-100">
                <div id="import-progress-bar"
                    class="h-full rounded-full bg-indigo-600 transition-[width] duration-500 ease-out"
                    style="width: {{ $import->status->value === 'completed' || $import->status->value === 'completed_with_errors' ? 100 : ($import->total_rows > 0 ? (int) floor(($import->processed_rows / $import->total_rows) * 100) : 0) }}%">
                </div>
            </div>
        </div>
        <dl class="grid gap-4 text-sm sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <dt class="text-slate-500">Status</dt>
                <dd id="import-status" class="mt-1 font-semibold text-slate-900">
                    {{ str_replace('_', ' ', ucfirst($import->status->value)) }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Baris diproses</dt>
                <dd id="import-progress" class="mt-1 font-semibold text-slate-900">{{ $import->processed_rows }} /
                    {{ $import->total_rows }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Berhasil</dt>
                <dd id="import-successful" class="mt-1 font-semibold text-emerald-700">{{ $import->successful_rows }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Gagal</dt>
                <dd id="import-failed" class="mt-1 font-semibold text-red-700">{{ $import->failed_rows }}</dd>
            </div>
        </dl>
        @if ($import->error_message)
            <p class="mt-4 rounded-xl bg-red-50 p-3 text-sm text-red-700">{{ $import->error_message }}</p>
        @endif
    </section>

    <section id="import-errors" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-1 border-b border-slate-200 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-slate-900">Kesalahan per baris CSV</h2>
                <p class="mt-1 text-sm text-slate-600">Periksa nomor baris dan perbaiki data tersebut di file CSV, lalu impor kembali.</p>
            </div>
            @if ($import->failed_rows > 0)
                <span class="inline-flex w-fit items-center gap-2 rounded-full bg-red-100 px-3 py-1 text-sm font-semibold text-red-800" role="status">
                    <span class="size-2 rounded-full bg-red-600" aria-hidden="true"></span>
                    {{ $import->failed_rows }} {{ $import->failed_rows === 1 ? 'baris bermasalah' : 'baris bermasalah' }}
                </span>
            @endif
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-lg divide-y divide-slate-200 text-left">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Nomor baris</th>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Pesan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100" id="import-errors-body">
                    @forelse ($errors as $error)
                        <tr class="bg-red-50/70 transition-colors hover:bg-red-100/70">
                            <td class="whitespace-nowrap px-6 py-4 align-top text-sm font-semibold text-red-800">
                                <span class="inline-flex items-center gap-2">
                                    <span class="size-2 rounded-full bg-red-600" aria-hidden="true"></span>
                                    Baris {{ $error->row_number }}
                                </span>
                            </td>
                            <td class="px-6 py-4 align-top text-sm leading-6 text-red-900">{{ $error->error_message }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="px-6 py-10 text-center text-sm text-slate-500">Belum ada kesalahan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div id="import-errors-pagination" class="border-t border-slate-200 px-6 py-4">
            @include('imports.pagination', ['errors' => $errors])
        </div>
    </section>

    <script>
        function onReady(callback) {
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', callback, { once: true });
            } else {
                callback();
            }
        }

        onReady(() => {
            const statusPanel = document.querySelector('[data-import-status-url]');
            const terminalStatuses = ['completed', 'completed_with_errors', 'failed'];
            let lastImportVersion = {{ $import->processed_rows }};
            let currentStatus = @json($import->status->value);

            function formatImportStatus(status) {
                const formatted = status.replaceAll('_', ' ');

                return formatted.charAt(0).toUpperCase() + formatted.slice(1);
            }

            function renderErrorRows(errorsBody) {
                return Array.from(errorsBody.rows).map((row) => row.outerHTML).join('');
            }

            function renderErrorPagination(template) {
                const pagination = document.getElementById('import-errors-pagination');
                pagination.innerHTML = template.innerHTML;
                pagination.querySelectorAll('a').forEach((link) => {
                    const url = new URL(link.href);
                    const detailUrl = new URL(window.location.href);
                    detailUrl.search = url.search;
                    link.href = detailUrl.toString();
                });
            }

            function applyImportStatus(data) {
                const incomingProcessed = Number(data.processed_rows ?? 0);

                if (incomingProcessed < lastImportVersion) {
                    return;
                }

                if (incomingProcessed === lastImportVersion && terminalStatuses.includes(currentStatus) && !terminalStatuses.includes(data.status)) {
                    return;
                }

                const percent = data.percentage ?? (
                    data.total_rows > 0
                        ? Math.min(100, Math.floor((incomingProcessed / data.total_rows) * 100))
                        : 0
                );

                document.getElementById('import-status').textContent = formatImportStatus(data.status);
                document.getElementById('import-progress').textContent = `${incomingProcessed} / ${data.total_rows}`;
                document.getElementById('import-progress-percent').textContent = `${percent}%`;
                document.getElementById('import-progress-track').setAttribute('aria-valuenow', percent);
                document.getElementById('import-progress-bar').style.width = `${percent}%`;

                if (data.successful_rows !== undefined) {
                    document.getElementById('import-successful').textContent = data.successful_rows;
                }

                document.getElementById('import-failed').textContent = data.failed_rows;
                lastImportVersion = incomingProcessed;
                currentStatus = data.status;
            }

            async function syncImportStatus() {
                if (!statusPanel) {
                    return;
                }

                const response = await fetch(statusPanel.dataset.importStatusUrl, {
                    headers: { 'Accept': 'application/json' },
                });
                if (!response.ok) {
                    return;
                }

                const data = await response.json();
                applyImportStatus(data);

                if (terminalStatuses.includes(data.status)) {
                    await refreshImportErrors();
                    if (window.Echo) {
                        window.Echo.leave(`imports.${statusPanel.dataset.importId}`);
                    }
                }
            }

            async function refreshImportErrors() {
                const response = await fetch(@json(route('imports.errors', $import)), {
                    headers: { 'Accept': 'text/html' },
                });
                if (!response.ok) {
                    return;
                }

                const html = new DOMParser().parseFromString(await response.text(), 'text/html');
                const errorsBody = html.getElementById('import-errors-body');
                if (errorsBody) {
                    document.getElementById('import-errors-body').innerHTML = errorsBody.innerHTML;
                }
                const errorsPagination = html.querySelector('nav[aria-label="Pagination Navigation"]')?.parentElement;
                if (errorsPagination) {
                    renderErrorPagination(errorsPagination);
                }
            }

            if (!statusPanel || terminalStatuses.includes(currentStatus)) {
                return;
            }

            if (window.Echo) {
                const importChannel = window.Echo.private(`imports.${statusPanel.dataset.importId}`);
                importChannel.listen('.import.progress.updated', async (data) => {
                    applyImportStatus(data);
                    if (terminalStatuses.includes(data.status)) {
                        await refreshImportErrors();
                        window.Echo.leave(`imports.${statusPanel.dataset.importId}`);
                    }
                });

                importChannel.subscribed(() => {
                    syncImportStatus();
                    refreshImportErrors();
                });

                importChannel.error(() => syncImportStatus());
            } else {
                syncImportStatus();
            }
        });
    </script>
@endsection
