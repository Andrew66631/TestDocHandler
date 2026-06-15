<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\DocumentRow;
use App\Models\Upload;
use App\Repositories\Contracts\DocumentRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

final class DocumentRepository
    implements DocumentRepositoryInterface
{
    public function createUpload(
        array $data
    ): Upload {

        return Upload::create($data);
    }

    public function updateUpload(
        int $id,
        array $data
    ): bool {

        return Upload::query()
                ->where('id', $id)
                ->update($data) > 0;
    }

    public function saveDocumentRows(
        array $rows
    ): void {
        DocumentRow::insert($rows);
    }

    public function findUploadById(
        int $id
    ): ?Upload {

        return Upload::query()
            ->with('rows')
            ->find($id);
    }

    public function deleteUpload(
        int $id
    ): bool {

        return Upload::query()
                ->where('id', $id)
                ->delete() > 0;
    }

    public function paginate(
        array $filters
    ): LengthAwarePaginator {

        $query = Upload::query();

        if (
            !empty($filters['status'])
        ) {

            $query->where(
                'status',
                $filters['status']
            );
        }

        if (
            !empty($filters['date'])
        ) {

            $query->whereDate(
                'created_at',
                $filters['date']
            );
        }

        return $query
            ->latest()
            ->paginate(
                perPage: 20
            );
    }

    public function getUploadRows(
        int $uploadId
    ): array {

        return DocumentRow::query()
            ->where(
                'upload_id',
                $uploadId
            )
            ->orderBy('id')
            ->get()
            ->toArray();
    }

    public function getAcceptedRows(
        int $uploadId
    ): array {

        return DocumentRow::query()
            ->where(
                'upload_id',
                $uploadId
            )
            ->where(
                'is_valid',
                true
            )
            ->orderBy('id')
            ->get()
            ->toArray();
    }

    public function getRejectedRows(
        int $uploadId
    ): array {

        return DocumentRow::query()
            ->where(
                'upload_id',
                $uploadId
            )
            ->where(
                'is_valid',
                false
            )
            ->orderBy('id')
            ->get()
            ->toArray();
    }

    public function statistics(): array
    {
        return DB::table('uploads')
            ->leftJoin(
                'document_rows',
                'uploads.id',
                '=',
                'document_rows.upload_id'
            )
            ->selectRaw('
                uploads.status,
                COUNT(DISTINCT uploads.id) as uploads_count,
                COUNT(document_rows.id) as rows_count,
                SUM(
                    CASE
                        WHEN document_rows.is_valid = true
                        THEN 1
                        ELSE 0
                    END
                ) as accepted_rows,
                SUM(
                    CASE
                        WHEN document_rows.is_valid = false
                        THEN 1
                        ELSE 0
                    END
                ) as rejected_rows
            ')
            ->groupBy(
                'uploads.status'
            )
            ->get()
            ->toArray();
    }
}