<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class UploadDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'file' => [
                'required',
                'file',
                'mimes:xlsx',
                'max:10240'
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'file.required' => 'Файл обязателен.',
            'file.file' => 'Некорректный файл.',
            'file.mimes' => 'Допускаются только xlsx файлы.',
            'file.max' => 'Максимальный размер 10 МБ.'
        ];
    }
}
