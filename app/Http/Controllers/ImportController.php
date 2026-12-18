<?php

namespace App\Http\Controllers;

use App\Enum\FileUploadStatus;
use App\Enum\ImportType;
use App\Jobs\Imports\ProcessCsvImport;
use App\Models\Import;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ImportController
{
    public function index(Request $request): View
    {
        $imports = $request->user()->imports()->latest()->paginate(10);

        return view('imports.index', ['imports' => $imports]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', Rule::enum(ImportType::class)],
            'file' => ['required', 'file', 'mimes:csv,txt', 'extensions:csv', 'max:10240'],
        ], [
            'file.mimes' => 'File harus berupa CSV yang valid.',
            'file.extensions' => 'Ekstensi file harus .csv.',
            'file.max' => 'Ukuran file maksimal 10 MB.',
        ]);

        $path = $request->file('file')->store('imports', 'local');

        try {
            $import = DB::transaction(fn (): Import => $request->user()->imports()->create([
                'type' => $data['type'],
                'file_path' => $path,
                'status' => FileUploadStatus::Pending,
            ]));
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($path);
            throw $exception;
        }

        ProcessCsvImport::dispatch($import->id)->afterCommit();

        return redirect()->route('imports.index')->with([
            'success' => true,
            'message' => 'File CSV berhasil diunggah dan sedang menunggu proses.',
        ]);
    }

    public function show(Request $request, Import $import): View
    {
        abort_unless($import->user_id === $request->user()->id, 404);

        return view('imports.show', [
            'import' => $import,
            'errors' => $import->errors()->orderBy('row_number')->paginate(50)->withPath(route('imports.show', $import)),
        ]);
    }

    public function status(Request $request, Import $import): JsonResponse
    {
        abort_unless($import->user_id === $request->user()->id, 404);

        $percentage = $import->total_rows > 0
            ? (int) floor(($import->processed_rows / $import->total_rows) * 100)
            : 0;
        if (in_array($import->status, [FileUploadStatus::Completed, FileUploadStatus::CompletedWithErrors], true)) {
            $percentage = 100;
        }

        return response()->json([
            'import_id' => $import->id,
            'status' => $import->status->value,
            'total_rows' => $import->total_rows,
            'processed_rows' => $import->processed_rows,
            'successful_rows' => $import->successful_rows,
            'failed_rows' => $import->failed_rows,
            'percentage' => $percentage,
        ]);
    }

    public function errors(Request $request, Import $import): View
    {
        abort_unless($import->user_id === $request->user()->id, 404);

        return view('imports.errors', [
            'import' => $import,
            'errors' => $import->errors()->orderBy('row_number')->paginate(50)->withPath(route('imports.show', $import)),
        ]);
    }
}
