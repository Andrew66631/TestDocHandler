<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UploadDocumentRequest;
use App\Services\DocumentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

final class DocumentController extends Controller
{
    public function __construct(
        private readonly DocumentService $documentService
    ) {
    }

    public function upload(
        UploadDocumentRequest $request
    ): JsonResponse {
        try {

            $result = $this->documentService
                ->processUpload(
                    $request->file('file')
                );

            return response()->json([
                'status' => 'success',
                'data' => $result->toArray(),
                'errors' => [],
                'meta' => [],
            ], 201);

        } catch (\RuntimeException $e) {

            return response()->json([
                'status' => 'error',
                'data' => null,
                'errors' => [
                    $e->getMessage(),
                ],
                'meta' => [],
            ], 422);

        } catch (Throwable $e) {

            report($e);

            return response()->json([
                'status' => 'error',
                'data' => null,
                'errors' => [
                    'Internal server error',
                ],
                'meta' => [],
            ], 500);
        }
    }

    public function index(
        Request $request
    ): JsonResponse {

        $uploads = $this->documentService
            ->getUploads([
                'status' => $request->string('status')->value(),
                'date' => $request->string('date')->value(),
                'page' => $request->integer('page', 1)
            ]);

        return response()->json([
            'status' => 'success',
            'data' => $uploads->items(),
            'errors' => [],
            'meta' => [
                'current_page' => $uploads->currentPage(),
                'last_page' => $uploads->lastPage(),
                'per_page' => $uploads->perPage(),
                'total' => $uploads->total(),
            ]
        ]);
    }

    public function show(
        int $id
    ): JsonResponse {

        $upload = $this->documentService
            ->getUpload($id);

        if (!$upload) {

            return response()->json([
                'status' => 'error',
                'data' => null,
                'errors' => [
                    'Загрузка не найдена'
                ],
                'meta' => []
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $upload,
            'errors' => [],
            'meta' => []
        ]);
    }

    public function form(
        int $id
    ): JsonResponse {

        $form = $this->documentService
            ->getForm($id);

        if (!$form) {

            return response()->json([
                'status' => 'error',
                'data' => null,
                'errors' => [
                    'Форма не найдена'
                ],
                'meta' => []
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $form,
            'errors' => [],
            'meta' => []
        ]);
    }

    public function rows(
        int $id
    ): JsonResponse {

        $upload = $this->documentService
            ->getUpload($id);

        if (!$upload) {

            return response()->json([
                'status' => 'error',
                'data' => null,
                'errors' => [
                    'Загрузка не найдена',
                ],
                'meta' => [],
            ], 404);
        }

        $rows = $this->documentService
            ->getRows($id);

        return response()->json([
            'status' => 'success',
            'data' => $rows,
            'errors' => [],
            'meta' => [],
        ]);
    }

    public function destroy(
        int $id
    ): JsonResponse {

        $deleted = $this->documentService
            ->deleteUpload($id);

        if (!$deleted) {

            return response()->json([
                'status' => 'error',
                'data' => null,
                'errors' => [
                    'Загрузка не найдена'
                ],
                'meta' => []
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'deleted' => true
            ],
            'errors' => [],
            'meta' => []
        ]);
    }
}
