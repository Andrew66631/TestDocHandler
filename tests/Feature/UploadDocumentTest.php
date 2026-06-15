<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Http\UploadedFile;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

final class UploadDocumentTest extends TestCase
{
    use RefreshDatabase;
    public function test_upload_excel_file(): void
    {
        $file = new UploadedFile(
            base_path('tests/Fixtures/documents.xlsx'),
            'documents.xlsx',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            null,
            true
        );

        $response = $this->post(
            '/api/documents/upload',
            [
                'file' => $file,
            ],
            [
                'X-API-Key' => env('API_KEY'),
            ]
        );

        $response
            ->assertCreated()
            ->assertJsonStructure([
                'status',
                'data' => [
                    'upload_id',
                    'status',
                    'accepted_rows',
                    'rejected_rows',
                    'processed_at',
                    'errors',
                ],
                'errors',
                'meta',
            ]);
    }
}