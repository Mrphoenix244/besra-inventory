<?php

namespace App\Application\Services;

use App\Application\Contracts\MasterDataRepository;
use App\Application\DTOs\PageResult;
use InvalidArgumentException;

final readonly class MasterDataService
{
    private const ALLOWED = ['categories', 'units', 'suppliers', 'items'];

    public function __construct(private MasterDataRepository $repository) {}

    public function page(string $resource, string $search, int $page): PageResult
    {
        $this->assertResource($resource);
        return $this->repository->page($resource, $search, $page);
    }
    public function options(string $resource): array
    {
        $this->assertResource($resource);
        return $this->repository->options($resource);
    }
    public function find(string $resource, int $id): array
    {
        $this->assertResource($resource);
        return $this->repository->find($resource, $id);
    }
    public function create(string $resource, array $data): int
    {
        $this->assertResource($resource);
        return $this->repository->create($resource, $data);
    }
    public function update(string $resource, int $id, array $data): void
    {
        $this->assertResource($resource);
        $this->repository->update($resource, $id, $data);
    }
    public function delete(string $resource, int $id): void
    {
        $this->assertResource($resource);
        $this->repository->delete($resource, $id);
    }
    private function assertResource(string $resource): void
    {
        if (!in_array($resource, self::ALLOWED, true)) throw new InvalidArgumentException('Data master tidak dikenal.');
    }
}
