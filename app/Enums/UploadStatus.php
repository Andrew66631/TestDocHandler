<?php

declare(strict_types=1);

namespace App\Enums;

enum UploadStatus: string
{
    case SUCCESS = 'success';

    case PARTIAL = 'partial';

    case FAILED = 'failed';
}