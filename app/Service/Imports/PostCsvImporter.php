<?php

namespace App\Service\Imports;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PostCsvImporter
{
    /** @param array<int, array{row_number: int, values: array<string, string>}> $rows
     * @return array{successful: int, failed: int, errors: array<int, array{row_number: int, error_message: string}>}
     */
    public function import(array $rows, int $userId): array
    {
        $errors = [];
        $records = [];
        $seenSlugs = [];
        $categorySlugs = [];

        foreach ($rows as $row) {
            if (isset($row['values']['__csv_error'])) {
                $errors[] = ['row_number' => $row['row_number'], 'error_message' => $row['values']['__csv_error']];

                continue;
            }

            $data = $row['values'];
            $validator = Validator::make($data, [
                'title' => ['required', 'string', 'max:50'],
                'slug' => ['required', 'string', 'max:50'],
                'category_slug' => ['required', 'string'],
                'content' => ['required', 'string'],
            ]);

            if ($validator->fails()) {
                $errors[] = ['row_number' => $row['row_number'], 'error_message' => $validator->errors()->first()];

                continue;
            }

            $categorySlugs[$data['category_slug']] = true;
            $records[] = ['row_number' => $row['row_number'], 'values' => $data];
        }

        $categories = $categorySlugs === [] ? collect() : Category::whereIn('slug', array_keys($categorySlugs))->get(['id', 'slug'])->keyBy('slug');
        $existingSlugs = $records === [] ? [] : Post::whereIn('slug', array_column(array_column($records, 'values'), 'slug'))->pluck('slug')->all();
        $existingSlugs = array_fill_keys($existingSlugs, true);
        $inserts = [];

        foreach ($records as $record) {
            $data = $record['values'];
            $slug = $data['slug'];

            if (isset($seenSlugs[$slug]) || isset($existingSlugs[$slug])) {
                $errors[] = ['row_number' => $record['row_number'], 'error_message' => "Slug '{$slug}' sudah digunakan atau duplikat dalam CSV."];

                continue;
            }

            $seenSlugs[$slug] = true;
            $category = $categories->get($data['category_slug']);

            if ($category === null) {
                $errors[] = ['row_number' => $record['row_number'], 'error_message' => "Kategori '{$data['category_slug']}' tidak ditemukan."];

                continue;
            }

            $inserts[] = [
                'title' => $data['title'],
                'slug' => $data['slug'],
                'user_id' => $userId,
                'category_id' => $category->id,
                'content' => $data['content'],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if ($inserts !== []) {
            DB::transaction(static fn () => Post::insert($inserts));
        }

        return ['successful' => count($inserts), 'failed' => count($errors), 'errors' => $errors];
    }
}
