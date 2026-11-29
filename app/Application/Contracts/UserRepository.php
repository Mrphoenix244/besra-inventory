<?php

namespace App\Application\Contracts;

use App\Application\DTOs\PageResult;

interface UserRepository
{
    public function page(string $search, int $page, int $perPage = 10): PageResult;
    public function find(int $id): array;
    public function create(array $data): int;
    public function update(int $id, array $data): void;
    public function delete(int $id): void;
}
