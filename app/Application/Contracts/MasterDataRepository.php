<?php

namespace App\Application\Contracts;

use App\Application\DTOs\PageResult;

interface MasterDataRepository
{
    public function page(string $resource, string $search, int $page, int $perPage = 10): PageResult;
    public function options(string $resource): array;
    public function find(string $resource, int $id): array;
    public function create(string $resource, array $data): int;
    public function update(string $resource, int $id, array $data): void;
    public function delete(string $resource, int $id): void;
}
