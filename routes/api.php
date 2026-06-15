<?php

use App\Http\Controllers\Api\DocumentController;
use App\Http\Middleware\ApiKeyMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware(ApiKeyMiddleware::class)
    ->prefix('documents')
    ->group(function () {

        Route::post('/upload', [
            DocumentController::class,
            'upload'
        ]);

        Route::get('/', [
            DocumentController::class,
            'index'
        ]);

        Route::get('/{id}', [
            DocumentController::class,
            'show'
        ]);

        Route::get('/{id}/form', [
            DocumentController::class,
            'form'
        ]);

        Route::get('/{id}/rows', [
            DocumentController::class,
            'rows'
        ]);

        Route::delete('/{id}', [
            DocumentController::class,
            'destroy'
        ]);
    });
