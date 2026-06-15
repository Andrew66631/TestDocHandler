<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class DocumentRow extends Model
{
    protected $table = 'document_rows';

    protected $fillable = [
        'upload_id',
        'document_number',
        'title',
        'author',
        'date',
        'amount',
        'description',
        'is_valid',
        'errors',
    ];

    protected $casts = [
        'date' => 'date',
        'amount' => 'float',
        'is_valid' => 'boolean',
        'errors' => 'array',
    ];

    public function upload(): BelongsTo
    {
        return $this->belongsTo(
            Upload::class,
            'upload_id'
        );
    }
}