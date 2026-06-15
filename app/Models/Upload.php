<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class Upload extends Model
{
    protected $table = 'uploads';

    protected $fillable = [
        'file_name',
        'status',
        'accepted_rows',
        'rejected_rows',
        'processed_at',
    ];

    protected $casts = [
        'processed_at' => 'datetime',
    ];

    public function rows(): HasMany
    {
        return $this->hasMany(
            DocumentRow::class,
            'upload_id'
        );
    }
}