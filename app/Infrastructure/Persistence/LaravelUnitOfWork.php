<?php

namespace App\Infrastructure\Persistence;

use App\Application\Contracts\UnitOfWork;
use Illuminate\Support\Facades\DB;

final class LaravelUnitOfWork implements UnitOfWork
{
    public function run(callable $operation): mixed
    {
        return DB::transaction($operation, 3);
    }
}
