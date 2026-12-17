@extends('layouts.app')

@section('title', 'Riwayat Import')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">Riwayat Import CSV</h1>
        <p class="mt-2 text-slate-600">Pantau status dan hasil import file CSV Anda.</p>
    </div>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-lg divide-y divide-slate-200 text-left">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Jenis</th>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Progres</th>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Dibuat</th>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($imports as $import)
                        @php
                            $initialPercent = in_array($import->status->value, ['completed', 'completed_with_errors'], true)
                                ? 100
                                : ($import->total_rows > 0 ? (int) floor(($import->processed_rows / $import->total_rows) * 100) : 0);
                        @endphp
                        <tr data-import-status-url="{{ route('imports.status', $import) }}"
                            data-import-id="{{ $import->id }}"
                            data-import-status="{{ $import->status->value }}"
                            data-processed-rows="{{ $import->processed_rows }}">
                            <td class="px-6 py-4 font-medium text-slate-900">{{ $import->type->value === 'categories' ? 'Kategori' : 'Post' }}</td>
                            <td class="import-status px-6 py-4 text-sm text-slate-700">{{ str_replace('_', ' ', ucfirst($import->status->value)) }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">
                                <div class="min-w-48">
                                    <div class="mb-1 flex justify-between gap-3"><span class="import-count">{{ $import->processed_rows }} / {{ $import->total_rows }}</span><span class="import-percent font-semibold">{{ $initialPercent }}%</span></div>
                                    <div class="h-2 overflow-hidden rounded-full bg-slate-100" role="progressbar" aria-label="Progres import CSV" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $initialPercent }}"><div class="import-bar h-full rounded-full bg-indigo-600 transition-[width] duration-500" style="width: {{ $initialPercent }}%"></div></div>
                                    <p class="mt-1 text-xs text-slate-500"><span class="import-successful">{{ $import->successful_rows }}</span> berhasil · <span class="import-failed">{{ $import->failed_rows }}</span> gagal</p>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ $import->created_at->format('d M Y H:i') }}</td>
                            <td class="px-6 py-4"><a class="font-semibold text-indigo-600 hover:text-indigo-700" href="{{ route('imports.show', $import) }}">Lihat</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-12 text-center text-sm text-slate-500">Belum ada riwayat import.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    @if ($imports->hasPages())
        <div class="mt-4">{{ $imports->links() }}</div>
    @endif

    <script>
        function onReady(callback) {
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', callback, { once: true });
            } else {
                callback();
            }
        }

        onReady(() => {
            const terminalStatuses = ['completed', 'completed_with_errors', 'failed'];

            function formatImportStatus(status) {
                const formatted = status.replaceAll('_', ' ');

                return formatted.charAt(0).toUpperCase() + formatted.slice(1);
            }

            function updateImportRow(row, data) {
                const incomingProcessed = Number(data.processed_rows ?? 0);
                const currentProcessed = Number(row.dataset.processedRows ?? 0);
                const currentStatus = row.dataset.importStatus ?? '';

                if (incomingProcessed < currentProcessed) {
                    return;
                }

                if (incomingProcessed === currentProcessed && terminalStatuses.includes(currentStatus) && !terminalStatuses.includes(data.status)) {
                    return;
                }

                row.dataset.processedRows = String(incomingProcessed);
                row.dataset.importStatus = data.status;

                const percent = data.percentage ?? (data.total_rows > 0 ? Math.min(100, Math.floor((incomingProcessed / data.total_rows) * 100)) : 0);

                row.querySelector('.import-status').textContent = formatImportStatus(data.status);
                row.querySelector('.import-count').textContent = `${incomingProcessed} / ${data.total_rows}`;
                row.querySelector('.import-percent').textContent = `${percent}%`;
                row.querySelector('[role="progressbar"]').setAttribute('aria-valuenow', percent);
                row.querySelector('.import-bar').style.width = `${percent}%`;

                if (data.successful_rows !== undefined) {
                    row.querySelector('.import-successful').textContent = data.successful_rows;
                }

                row.querySelector('.import-failed').textContent = data.failed_rows;

                if (terminalStatuses.includes(data.status) && window.Echo) {
                    window.Echo.leave(`imports.${row.dataset.importId}`);
                }
            }

            async function syncImportRow(row) {
                const response = await fetch(row.dataset.importStatusUrl, { headers: { 'Accept': 'application/json' } });
                if (!response.ok) {
                    return;
                }

                updateImportRow(row, await response.json());
            }

            const activeRows = Array.from(document.querySelectorAll('[data-import-status-url]'))
                .filter((row) => !terminalStatuses.includes(row.dataset.importStatus ?? ''));

            if (window.Echo) {
                activeRows.forEach((row) => {
                    const channel = window.Echo.private(`imports.${row.dataset.importId}`);
                    channel.listen('.import.progress.updated', (data) => updateImportRow(row, data));
                    channel.subscribed(() => syncImportRow(row));
                    channel.error(() => syncImportRow(row));
                });
            } else {
                activeRows.forEach(syncImportRow);
            }
        });
    </script>
@endsection
