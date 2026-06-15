<?php

declare(strict_types=1);

namespace App\DTO;

final class UploadResultDto
{
    private int $uploadId;

    private string $status;

    private int $acceptedRows;

    private int $rejectedRows;

    private string $processedAt;

    private array $errors = [];

    public function getUploadId(): int
    {
        return $this->uploadId;
    }

    public function setUploadId(
        int $uploadId
    ): self {

        $this->uploadId = $uploadId;

        return $this;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(
        string $status
    ): self {

        $this->status = $status;

        return $this;
    }

    public function getAcceptedRows(): int
    {
        return $this->acceptedRows;
    }

    public function setAcceptedRows(
        int $acceptedRows
    ): self {

        $this->acceptedRows = $acceptedRows;

        return $this;
    }

    public function getRejectedRows(): int
    {
        return $this->rejectedRows;
    }

    public function setRejectedRows(
        int $rejectedRows
    ): self {

        $this->rejectedRows = $rejectedRows;

        return $this;
    }

    public function getProcessedAt(): string
    {
        return $this->processedAt;
    }

    public function setProcessedAt(
        string $processedAt
    ): self {

        $this->processedAt = $processedAt;

        return $this;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function setErrors(
        array $errors
    ): self {

        $this->errors = $errors;

        return $this;
    }

    public function toArray(): array
    {
        return [
            'upload_id' => $this->uploadId,
            'status' => $this->status,
            'accepted_rows' => $this->acceptedRows,
            'rejected_rows' => $this->rejectedRows,
            'processed_at' => $this->processedAt,
            'errors' => $this->errors,
        ];
    }
}