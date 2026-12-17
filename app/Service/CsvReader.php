<?php

namespace App\Service;

use App\Exceptions\InvalidCsvException;
use Generator;

class CsvReader
{
    /** @var resource */
    private $file;

    /** @var array<int, string> */
    private array $headers;

    /** @param resource $file */
    public function __construct($file, array $expectedHeaders)
    {
        if (! is_resource($file)) {
            throw new InvalidCsvException('File CSV kosong atau tidak bisa dibaca.');
        }

        $header = fgetcsv($file);

        if ($header === false || $header === [null]) {
            throw new InvalidCsvException('File CSV kosong atau tidak bisa dibaca.');
        }

        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]);
        $header = array_map(static fn ($value): string => trim((string) $value), $header);

        if (count($header) !== count(array_unique($header)) || array_diff($expectedHeaders, $header) !== [] || array_diff($header, $expectedHeaders) !== []) {
            throw new InvalidCsvException('Header CSV tidak valid. Kolom wajib: '.implode(', ', $expectedHeaders).'.');
        }

        $this->file = $file;
        $this->headers = $header;
    }

    /** @return Generator<int, array{row_number: int, values: array<string, string>}> */
    public function rows(): Generator
    {
        $rowNumber = 1;

        while (($row = fgetcsv($this->file)) !== false) {
            $rowNumber++;

            if (count($row) !== count($this->headers)) {
                yield ['row_number' => $rowNumber, 'values' => ['__csv_error' => 'Jumlah kolom tidak sesuai header.']];

                continue;
            }

            yield [
                'row_number' => $rowNumber,
                'values' => array_combine($this->headers, array_map(static fn ($value): string => trim((string) $value), $row)),
            ];
        }
    }
}
