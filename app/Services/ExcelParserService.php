<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Http\UploadedFile;
use RuntimeException;
use Maatwebsite\Excel\Facades\Excel;

final class ExcelParserService
{
    private const REQUIRED_COLUMNS = [
        'document_number',
        'title',
        'author',
        'date',
        'amount',
        'description',
    ];

    /**
     * парсинг excel
     * @param UploadedFile $file
     * @return array
     */
    public function parse(
        UploadedFile $file
    ): array {

        if (!$file->isValid()) {
            throw new RuntimeException(
                'Uploaded file is invalid.'
            );
        }

        $extension = strtolower(
            $file->getClientOriginalExtension()
        );

        if ($extension !== 'xlsx') {
            throw new RuntimeException(
                'Only xlsx files are allowed.'
            );
        }

        $sheets = Excel::toArray(
            [],
            $file
        );

        if (empty($sheets)) {
            throw new RuntimeException(
                'Excel file contains no sheets.'
            );
        }

        $rows = $sheets[0];

        if (empty($rows)) {
            throw new RuntimeException(
                'Excel file is empty.'
            );
        }

        return $rows;
    }

    /**
     * валидация заголовков
     * @param array $headers
     * @return array
     */
    public function validateHeaders(
        array $headers
    ): array {

        $normalizedHeaders = array_map(
            static fn ($header) => trim(
                mb_strtolower(
                    (string)$header
                )
            ),
            $headers
        );

        return array_values(
            array_diff(
                self::REQUIRED_COLUMNS,
                $normalizedHeaders
            )
        );
    }

    /**
     * Преобразование в массив.
     */
    public function mapRowToArray(
        array $row
    ): array {

        return [
            'document_number' => $row[0] ?? null,
            'title' => $row[1] ?? null,
            'author' => $row[2] ?? null,
            'date' => $row[3] ?? null,
            'amount' => $row[4] ?? null,
            'description' => $row[5] ?? null,
        ];
    }

    public function getRequiredColumns(): array
    {
        return self::REQUIRED_COLUMNS;
    }

    public function validateMimeType(
        UploadedFile $file
    ): bool {

        $mime = $file->getMimeType();

        return in_array(
            $mime,
            [
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'application/octet-stream',
            ],
            true
        );
    }

    /**
     * проверка структуры файла.
     */
    public function validateStructure(
        UploadedFile $file
    ): void {

        if (!$this->validateMimeType($file)) {

            throw new RuntimeException(
                'Invalid MIME type.'
            );
        }

        $rows = $this->parse($file);

        $headers = $rows[0] ?? [];

        $missingColumns = $this->validateHeaders(
            $headers
        );

        if (!empty($missingColumns)) {

            throw new RuntimeException(
                sprintf(
                    'Missing required columns: %s',
                    implode(', ', $missingColumns)
                )
            );
        }
    }
}