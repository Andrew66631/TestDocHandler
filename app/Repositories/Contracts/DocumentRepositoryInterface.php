<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\Upload;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface DocumentRepositoryInterface
{
    public function createUpload(
        array $data
    ): Upload;

    public function updateUpload(
        int $id,
        array $data
    ): bool;

    public function saveDocumentRows(
        array $rows
    ): void;

    public function findUploadById(
        int $id
    ): ?Upload;

    public function deleteUpload(
        int $id
    ): bool;

    public function paginate(
        array $filters
    ): LengthAwarePaginator;

    public function getUploadRows(
        int $uploadId
    ): array;

    public function getAcceptedRows(
        int $uploadId
    ): array;

    public function getRejectedRows(
        int $uploadId
    ): array;

    public function statistics(): array;
}