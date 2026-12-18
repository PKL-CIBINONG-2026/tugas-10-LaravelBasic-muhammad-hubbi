<?php

namespace App\Jobs\Imports;

use App\Enum\FileUploadStatus;
use App\Enum\ImportType;
use App\Events\ImportProgressUpdated;
use App\Exceptions\InvalidCsvException;
use App\Models\Import;
use App\Service\CsvReader;
use App\Service\Imports\CategoryCsvImporter;
use App\Service\Imports\PostCsvImporter;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProcessCsvImport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private int $lastBroadcastPercentage = -1;

    private ?string $lastBroadcastStatus = null;

    private int $lastBroadcastTotalRows = -1;

    public function __construct(public int $importId)
    {
        $this->onQueue('imports');
    }

    public function handle(CategoryCsvImporter $categories, PostCsvImporter $posts): void
    {
        $import = Import::findOrFail($this->importId);

        if (in_array($import->status, [FileUploadStatus::Completed, FileUploadStatus::CompletedWithErrors], true)) {
            return;
        }

        $disk = Storage::disk('local');
        $stream = $disk->readStream($import->file_path);

        if (! is_resource($stream)) {
            $this->failImport($import, 'File CSV tidak dapat dibaca.');

            return;
        }

        try {
            $shouldProcess = DB::transaction(function () use ($import): bool {
                $current = Import::query()->lockForUpdate()->findOrFail($import->id);

                if (in_array($current->status, [FileUploadStatus::Completed, FileUploadStatus::CompletedWithErrors], true)) {
                    return false;
                }

                $current->update([
                    'status' => FileUploadStatus::Processing,
                    'error_message' => null,
                ]);

                return true;
            });

            if (! $shouldProcess) {
                return;
            }

            $import = $import->fresh();
            $this->broadcastProgress($import);
            $skipRows = $import->processed_rows;
            $headers = $import->type === ImportType::Categories
                ? ['name', 'slug', 'description']
                : ['title', 'slug', 'category_slug', 'content'];

            try {
                $reader = new CsvReader($stream, $headers);
            } catch (InvalidCsvException $exception) {
                $this->failImport($import, $exception->getMessage());
                $disk->delete($import->file_path);

                return;
            }

            if ($import->total_rows === 0) {
                $totalRows = iterator_count($reader->rows());
                rewind($stream);
                $reader = new CsvReader($stream, $headers);
                $import->update(['total_rows' => $totalRows]);
                $import = $import->fresh();
                $this->broadcastProgress($import);
            }

            $processed = $import->processed_rows;
            $successful = $import->successful_rows;
            $failed = $import->failed_rows;
            $rowsSeen = 0;
            $chunk = [];

            foreach ($reader->rows() as $row) {
                if ($rowsSeen < $skipRows) {
                    $rowsSeen++;

                    continue;
                }

                if ($failed >= 1000) {
                    $this->failImport($import, 'Baris yang error sudah lebih dari 1000');

                    return;
                }

                $rowsSeen++;
                $chunk[] = $row;

                $nextPercentage = min(100, ((int) floor(($processed / max(1, $import->total_rows)) * 100)) + 1);
                $nextThreshold = (int) ceil(($nextPercentage * $import->total_rows) / 100);
                $rowsUntilThreshold = max(1, $nextThreshold - $processed);

                if (count($chunk) === min(500, $rowsUntilThreshold)) {
                    [$processed, $successful, $failed] = $this->processChunk($import, $chunk, $categories, $posts, $processed, $successful, $failed);
                    $chunk = [];
                    $import = $import->fresh();
                    $this->broadcastProgress($import);
                }
            }

            if ($chunk !== []) {
                [$processed, $successful, $failed] = $this->processChunk($import, $chunk, $categories, $posts, $processed, $successful, $failed);
                $import = $import->fresh();
                $this->broadcastProgress($import);
            }

            $finished = DB::transaction(function () use ($import, $failed): bool {
                $current = Import::query()->lockForUpdate()->findOrFail($import->id);
                $current->update([
                    'status' => $failed === 0 ? FileUploadStatus::Completed : FileUploadStatus::CompletedWithErrors,
                ]);

                return true;
            });

            $this->broadcastProgress($import->fresh());

            if ($finished) {
                $disk->delete($import->file_path);
            }
        } finally {
            fclose($stream);
        }
    }

    public function failed(): void
    {
        $import = Import::find($this->importId);
        if ($import !== null) {
            $import->update([
                'status' => FileUploadStatus::Pending,
                'error_message' => null,
            ]);
            $this->broadcastProgress($import->fresh());
        }
    }

    private function failImport(Import $import, string $message): void
    {
        $import->update([
            'status' => FileUploadStatus::Failed,
            'error_message' => $message,
        ]);
        $this->broadcastProgress($import->fresh());
    }

    private function processChunk(Import $import, array $rows, CategoryCsvImporter $categories, PostCsvImporter $posts, int $processed, int $successful, int $failed): array
    {
        return DB::transaction(function () use ($import, $rows, $categories, $posts): array {
            $current = Import::query()->lockForUpdate()->findOrFail($import->id);
            $result = $current->type === ImportType::Categories
                ? $categories->import($rows)
                : $posts->import($rows, $current->user_id);

            if ($result['errors'] !== []) {
                $current->errors()->createMany($result['errors']);
            }

            $current->update([
                'processed_rows' => $current->processed_rows + count($rows),
                'successful_rows' => $current->successful_rows + $result['successful'],
                'failed_rows' => $current->failed_rows + $result['failed'],
            ]);

            return [$current->processed_rows, $current->successful_rows, $current->failed_rows];
        });
    }

    private function broadcastProgress(Import $import): void
    {
        $totalRows = $import->total_rows;
        $percentage = $totalRows > 0
            ? (int) floor(($import->processed_rows / $totalRows) * 100)
            : 0;
        $percentage = in_array($import->status, [FileUploadStatus::Completed, FileUploadStatus::CompletedWithErrors], true)
            ? 100
            : $percentage;
        $lastBroadcastPercentage = $this->lastBroadcastPercentage ?? -1;
        $lastBroadcastTotalRows = $this->lastBroadcastTotalRows ?? -1;

        if (
            $percentage <= $lastBroadcastPercentage
            && $import->status->value === $this->lastBroadcastStatus
            && $totalRows === $lastBroadcastTotalRows
        ) {
            return;
        }

        $this->lastBroadcastPercentage = $percentage;
        $this->lastBroadcastStatus = $import->status->value;
        $this->lastBroadcastTotalRows = $totalRows;
        event(new ImportProgressUpdated(
            importId: $import->id,
            processedRows: $import->processed_rows,
            totalRows: $totalRows,
            failedRows: $import->failed_rows,
            percentage: $percentage,
            status: $import->status->value,
            successfulRows: $import->successful_rows,
        ));
    }
}
