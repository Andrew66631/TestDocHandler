<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\UploadStatus;
use App\Repositories\Contracts\DocumentRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use App\DTO\DocumentRowDto;
use App\DTO\UploadResultDto;
use PhpOffice\PhpSpreadsheet\Shared\Date;

final class DocumentService
{
    public function __construct(
        private readonly ExcelParserService $excelParserService,
        private readonly DocumentValidatorService $validatorService,
        private readonly DocumentRepositoryInterface $repository
    ) {
    }

    public function processUpload(
        UploadedFile $file
    ): UploadResultDto {

        return DB::transaction(function () use ($file) {

            $rows = $this->excelParserService->parse($file);
//dd($rows);
            if (empty($rows)) {
                throw new \RuntimeException(
                    'Excel file is empty.'
                );
            }

            $headers = array_shift($rows);

            $missingColumns = $this
                ->excelParserService
                ->validateHeaders($headers);

            if (!empty($missingColumns)) {
                throw new \RuntimeException(
                    sprintf(
                        'Missing columns: %s',
                        implode(', ', $missingColumns)
                    )
                );
            }

            $upload = $this->repository->createUpload([
                'file_name' => $file->getClientOriginalName(),
                'status' => UploadStatus::FAILED->value,
                'accepted_rows' => 0,
                'rejected_rows' => 0,
                'processed_at' => now(),
            ]);

            $acceptedRows = [];
            $rejectedRows = [];

            foreach ($rows as $index => $row) {

                $rowNumber = $index + 2;

                $preparedRow = [
                    'document_number' => $row[0] ?? null,
                    'title' => $row[1] ?? null,
                    'author' => $row[2] ?? null,
                    'date' => $row[3] ?? null,
                    'amount' => $row[4] ?? null,
                    'description' => $row[5] ?? null,
                ];
                if (is_numeric($preparedRow['date'])) {

                    $preparedRow['date'] = Date::excelToDateTimeObject(
                        (float)$preparedRow['date']
                    )->format('d-m-Y');
                }
                dump($preparedRow['date']);
                $validation = $this
                    ->validatorService
                    ->validate($preparedRow);

                if (!$validation['valid']) {

                    $rejectedRows[] = [
                        'upload_id' => $upload->id,

                        'document_number' =>
                            $preparedRow['document_number'],

                        'title' =>
                            $preparedRow['title'],

                        'author' =>
                            $preparedRow['author'],

                        'date' => null,

                        'amount' => 0,

                        'description' =>
                            $preparedRow['description'],

                        'is_valid' => false,

                        'errors' => json_encode(
                            [
                                'row' => $rowNumber,
                                'errors' => $validation['errors'],
                            ],
                            JSON_UNESCAPED_UNICODE
                        ),

                        'created_at' => now(),
                        'updated_at' => now(),
                    ];

                    continue;
                }
                $dto = (new DocumentRowDto())
                    ->setDocumentNumber(
                        (string) $preparedRow['document_number']
                    )
                    ->setTitle(
                        $validation['title']
                    )
                    ->setAuthor(
                        (string) $preparedRow['author']
                    )
                    ->setDate(
                        $validation['date']
                    )
                    ->setAmount(
                        $validation['amount']
                    )
                    ->setDescription(
                        $validation['description']
                    );

                $acceptedRows[] = array_merge(
                    $dto->toArray(),
                    [
                        'upload_id' => $upload->id,

                        'is_valid' => true,

                        'errors' => null,

                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }

            if (!empty($acceptedRows)) {

                $this->repository
                    ->saveDocumentRows(
                        $acceptedRows
                    );
            }

            if (!empty($rejectedRows)) {

                $this->repository
                    ->saveDocumentRows(
                        $rejectedRows
                    );
            }

            $acceptedCount = count($acceptedRows);
            $rejectedCount = count($rejectedRows);

            $status = match (true) {

                $acceptedCount > 0
                && $rejectedCount === 0
                => UploadStatus::SUCCESS,

                $acceptedCount > 0
                && $rejectedCount > 0
                => UploadStatus::PARTIAL,

                default
                => UploadStatus::FAILED,
            };

            $upload->update([
                'status' => $status->value,
                'accepted_rows' => $acceptedCount,
                'rejected_rows' => $rejectedCount,
            ]);

            return (new UploadResultDto())
                ->setUploadId(
                    $upload->id
                )
                ->setStatus(
                    $status->value
                )
                ->setAcceptedRows(
                    $acceptedCount
                )
                ->setRejectedRows(
                    $rejectedCount
                )
                ->setProcessedAt(
                    now()->toDateTimeString()
                )
                ->setErrors(
                    collect($rejectedRows)
                        ->map(
                            fn(array $row) => json_decode(
                                $row['errors'],
                                true
                            )
                        )
                        ->values()
                        ->toArray()
                );
        });
    }

    public function getUploads(
        array $filters
    ): LengthAwarePaginator {

        return $this->repository
            ->paginate($filters);
    }

    public function getUpload(
        int $id
    ): ?array {

        $upload = $this->repository
            ->findUploadById($id);

        if (!$upload) {
            return null;
        }

        return [
            'id' => $upload->id,
            'file_name' => $upload->file_name,
            'status' => $upload->status,
            'accepted_rows' => $upload->accepted_rows,
            'rejected_rows' => $upload->rejected_rows,
            'processed_at' => $upload->processed_at,
            'created_at' => $upload->created_at,
        ];
    }

    public function getForm(
        int $id
    ): ?array {

        $upload = $this->repository
            ->findUploadById($id);

        if (!$upload) {
            return null;
        }

        $rows = $this->repository
            ->getUploadRows($id);

        return [
            'upload_id' => $upload->id,

            'status' => $upload->status,

            'processed_at' => $upload->processed_at,

            'records_count' =>
                $upload->accepted_rows,

            'documents' => $rows
        ];
    }

    public function getRows(
        int $id
    ): array {

        return $this->repository
            ->getUploadRows($id);
    }

    public function deleteUpload(
        int $id
    ): bool {

        return $this->repository
            ->deleteUpload($id);
    }
}