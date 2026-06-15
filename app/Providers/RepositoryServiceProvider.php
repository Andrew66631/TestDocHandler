<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\DocumentRepository;
use App\Repositories\Contracts\DocumentRepositoryInterface;

final class RepositoryServiceProvider
    extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            DocumentRepositoryInterface::class,
            DocumentRepository::class
        );
    }

    public function boot(): void
    {
    }
}