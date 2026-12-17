<tbody class="divide-y divide-slate-100" id="import-errors-body">
    @forelse ($errors as $error)
        <tr>
            <td class="px-6 py-4 text-sm font-medium text-slate-900">{{ $error->row_number }}</td>
            <td class="px-6 py-4 text-sm text-slate-600">{{ $error->error_message }}</td>
        </tr>
    @empty
        <tr><td colspan="2" class="px-6 py-10 text-center text-sm text-slate-500">Belum ada kesalahan.</td></tr>
    @endforelse
</tbody>
