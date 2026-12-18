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
        <tr><td colspan="2" class="px-6 py-10 text-center text-sm text-slate-500">Belum ada kesalahan.</td></tr>
    @endforelse
</tbody>
