<?php

namespace App\Application\Contracts;

interface InventoryRepository
{
    public function lockItem(int $itemId): array;
    public function createIncoming(array $header, array $details): int;
    public function createOutgoing(array $header, array $details): int;
    public function createStockOpname(array $header, array $details): int;
    public function changeStock(int $itemId, int $delta): int;
    public function addMovement(array $movement): void;
}
