<?php

namespace App\Service\Imports;

use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CategoryCsvImporter
{
    /** @param array<int, array{row_number: int, values: array<string, string>}> $rows
     * @return array{successful: int, failed: int, errors: array<int, array{row_number: int, error_message: string}>}
     */
    public function import(array $rows): array
    {
        $errors = [];
        $records = [];
        $seenSlugs = [];

        foreach ($rows as $row) {
            $data = $row['values'];
            $validator = isset($data['__csv_error']) ? null : Validator::make($data, [
                'name' => ['required', 'string', 'max:20'],
                'slug' => ['required', 'string', 'max:255'],
                'description' => ['required', 'string'],
            ]);

            if ($validator === null || $validator->fails()) {
                $errors[] = ['row_number' => $row['row_number'], 'error_message' => $data['__csv_error'] ?? $validator?->errors()->first()];

                continue;
            }

            $slug = $data['slug'];
            $records[] = [
                'row_number' => $row['row_number'],
                'name' => $data['name'],
                'slug' => $slug,
                'description' => $data['description'],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        $existingSlugs = $records === [] ? [] : Category::whereIn('slug', array_column($records, 'slug'))->pluck('slug')->all();
        $existingSlugs = array_fill_keys($existingSlugs, true);
        $inserts = [];
        foreach ($records as $record) {
            $slug = $record['slug'];

            if (isset($seenSlugs[$slug]) || isset($existingSlugs[$slug])) {
                $errors[] = ['row_number' => $record['row_number'], 'error_message' => "Slug '{$slug}' sudah digunakan atau duplikat dalam CSV."];

                continue;
            }

            $seenSlugs[$slug] = true;
            $inserts[] = $record;
        }

        if ($inserts !== []) {
            $records = array_map(
                static function (array $record): array {
                    return array_diff_key($record, [
                        'row_number' => true,
                    ]);
                },
                $inserts,
            );

            DB::transaction(static function () use ($records): void {
                Category::insert($records);
            });
        }

        return ['successful' => count($inserts), 'failed' => count($errors), 'errors' => $errors];
    }
}
