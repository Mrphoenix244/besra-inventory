<?php

namespace App\Application\Contracts;

use App\Application\DTOs\PageResult;

interface InventoryQueryRepository
{
    public function dashboard(): array;
    public function itemsForTransaction(): array;
    public function suppliers(): array;
    public function transactions(string $type, array $filters, int $page): PageResult;
    public function transaction(string $type, int $id): array;
    public function stockOpnames(array $filters, int $page): PageResult;
    public function stockOpname(int $id): array;
    public function movements(array $filters, int $page): PageResult;
    public function stockReport(array $filters): array;
    public function transactionReport(string $type, array $filters): array;
}
