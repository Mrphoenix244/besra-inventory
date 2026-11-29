<?php

namespace App\Providers;

use App\Application\Contracts\DocumentNumberGenerator;
use App\Application\Contracts\InventoryQueryRepository;
use App\Application\Contracts\InventoryRepository;
use App\Application\Contracts\MasterDataRepository;
use App\Application\Contracts\UnitOfWork;
use App\Application\Contracts\UserRepository;
use App\Infrastructure\Persistence\DatabaseDocumentNumberGenerator;
use App\Infrastructure\Persistence\LaravelUnitOfWork;
use App\Infrastructure\Repositories\EloquentInventoryQueryRepository;
use App\Infrastructure\Repositories\EloquentInventoryRepository;
use App\Infrastructure\Repositories\EloquentMasterDataRepository;
use App\Infrastructure\Repositories\EloquentUserRepository;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(InventoryRepository::class, EloquentInventoryRepository::class);
        $this->app->bind(InventoryQueryRepository::class, EloquentInventoryQueryRepository::class);
        $this->app->bind(MasterDataRepository::class, EloquentMasterDataRepository::class);
        $this->app->bind(UserRepository::class, EloquentUserRepository::class);
        $this->app->bind(UnitOfWork::class, LaravelUnitOfWork::class);
        $this->app->bind(DocumentNumberGenerator::class, DatabaseDocumentNumberGenerator::class);
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();
    }
}
