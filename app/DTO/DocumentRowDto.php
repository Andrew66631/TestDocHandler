<?php

declare(strict_types=1);

namespace App\DTO;

final class DocumentRowDto
{
    private string $documentNumber;

    private string $title;

    private string $author;

    private string $date;

    private float $amount;

    private ?string $description = null;

    public function getDocumentNumber(): string
    {
        return $this->documentNumber;
    }

    public function setDocumentNumber(
        string $documentNumber
    ): self {

        $this->documentNumber = $documentNumber;

        return $this;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(
        string $title
    ): self {

        $this->title = $title;

        return $this;
    }

    public function getAuthor(): string
    {
        return $this->author;
    }

    public function setAuthor(
        string $author
    ): self {

        $this->author = $author;

        return $this;
    }

    public function getDate(): string
    {
        return $this->date;
    }

    public function setDate(
        string $date
    ): self {

        $this->date = $date;

        return $this;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function setAmount(
        float $amount
    ): self {

        $this->amount = $amount;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(
        ?string $description
    ): self {

        $this->description = $description;

        return $this;
    }

    public function toArray(): array
    {
        return [
            'document_number' => $this->documentNumber,
            'title' => $this->title,
            'author' => $this->author,
            'date' => $this->date,
            'amount' => $this->amount,
            'description' => $this->description,
        ];
    }
}