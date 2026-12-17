<?php

namespace App\Models;

use App\Enum\FileUploadStatus;
use App\Enum\ImportType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Import extends Model
{
    protected $fillable = [
        'user_id', 'type', 'file_path', 'status', 'total_rows', 'processed_rows',
        'successful_rows', 'failed_rows', 'error_message',
    ];

    protected function casts(): array
    {
        return [
            'type' => ImportType::class,
            'status' => FileUploadStatus::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function errors(): HasMany
    {
        return $this->hasMany(ImportError::class);
    }
}
