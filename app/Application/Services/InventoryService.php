<?php

namespace App\Application\Services;

use App\Application\Contracts\DocumentNumberGenerator;
use App\Application\Contracts\InventoryRepository;
use App\Application\Contracts\UnitOfWork;
use App\Domain\Inventory\InventoryException;

final readonly class InventoryService
{
    public function __construct(
        private InventoryRepository $repository,
        private UnitOfWork $unitOfWork,
        private DocumentNumberGenerator $numbers,
    ) {}

    public function recordIncoming(array $input, int $userId): int
    {
        $details = $this->normalizeDetails($input['items'] ?? []);

        return $this->unitOfWork->run(function () use ($input, $userId, $details) {
            $number = $this->numbers->next('BM', $input['date']);
            $id = $this->repository->createIncoming([
                'number' => $number,
                'date' => $input['date'],
                'supplier_id' => (int) $input['supplier_id'],
                'user_id' => $userId,
                'note' => $input['note'] ?? null,
            ], $details);

            foreach ($details as $detail) {
                $item = $this->repository->lockItem($detail['item_id']);
                $balance = $this->repository->changeStock($detail['item_id'], $detail['quantity']);
                $this->repository->addMovement([
                    'item_id' => $detail['item_id'], 'type' => 'IN',
                    'reference_type' => 'incoming_good', 'reference_id' => $id,
                    'reference_number' => $number, 'quantity_in' => $detail['quantity'],
                    'quantity_out' => 0, 'balance' => $balance, 'user_id' => $userId,
                    'occurred_at' => new \DateTimeImmutable(),
                ]);
            }
            return $id;
        });
    }

    public function recordOutgoing(array $input, int $userId): int
    {
        $details = $this->normalizeDetails($input['items'] ?? []);

        return $this->unitOfWork->run(function () use ($input, $userId, $details) {
            foreach ($details as $detail) {
                $item = $this->repository->lockItem($detail['item_id']);
                if ($item['current_stock'] < $detail['quantity']) {
                    throw InventoryException::insufficientStock($item['name'], $item['current_stock'], $detail['quantity']);
                }
            }

            $number = $this->numbers->next('BK', $input['date']);
            $id = $this->repository->createOutgoing([
                'number' => $number, 'date' => $input['date'],
                'destination' => trim($input['destination']), 'user_id' => $userId,
                'note' => $input['note'] ?? null,
            ], $details);

            foreach ($details as $detail) {
                $balance = $this->repository->changeStock($detail['item_id'], -$detail['quantity']);
                $this->repository->addMovement([
                    'item_id' => $detail['item_id'], 'type' => 'OUT',
                    'reference_type' => 'outgoing_good', 'reference_id' => $id,
                    'reference_number' => $number, 'quantity_in' => 0,
                    'quantity_out' => $detail['quantity'], 'balance' => $balance,
                    'user_id' => $userId, 'occurred_at' => new \DateTimeImmutable(),
                ]);
            }
            return $id;
        });
    }

    public function recordStockOpname(array $input, int $userId): int
    {
        $details = $this->normalizePhysicalCounts($input['items'] ?? []);

        return $this->unitOfWork->run(function () use ($input, $userId, $details) {
            $number = $this->numbers->next('SO', $input['date']);
            $prepared = [];
            foreach ($details as $detail) {
                $item = $this->repository->lockItem($detail['item_id']);
                $prepared[] = [
                    'item_id' => $detail['item_id'],
                    'system_quantity' => $item['current_stock'],
                    'physical_quantity' => $detail['physical_quantity'],
                    'difference' => $detail['physical_quantity'] - $item['current_stock'],
                ];
            }

            $id = $this->repository->createStockOpname([
                'number' => $number, 'date' => $input['date'],
                'user_id' => $userId, 'note' => $input['note'] ?? null,
            ], $prepared);

            foreach ($prepared as $detail) {
                $delta = $detail['difference'];
                $balance = $delta === 0
                    ? $detail['system_quantity']
                    : $this->repository->changeStock($detail['item_id'], $delta);
                $this->repository->addMovement([
                    'item_id' => $detail['item_id'], 'type' => 'ADJUSTMENT',
                    'reference_type' => 'stock_opname', 'reference_id' => $id,
                    'reference_number' => $number,
                    'quantity_in' => max(0, $delta), 'quantity_out' => max(0, -$delta),
                    'balance' => $balance, 'user_id' => $userId, 'occurred_at' => new \DateTimeImmutable(),
                ]);
            }
            return $id;
        });
    }

    private function normalizeDetails(array $items): array
    {
        if ($items === []) throw InventoryException::emptyDetails();
        $seen = [];
        $result = [];
        foreach ($items as $row) {
            $itemId = (int) ($row['item_id'] ?? 0);
            $quantity = (int) ($row['quantity'] ?? 0);
            if ($itemId < 1 || $quantity < 1) throw InventoryException::invalidQuantity();
            if (isset($seen[$itemId])) throw InventoryException::duplicateItem();
            $seen[$itemId] = true;
            $result[] = ['item_id' => $itemId, 'quantity' => $quantity];
        }
        usort($result, fn (array $a, array $b) => $a['item_id'] <=> $b['item_id']);
        return $result;
    }

    private function normalizePhysicalCounts(array $items): array
    {
        if ($items === []) throw InventoryException::emptyDetails();
        $seen = [];
        $result = [];
        foreach ($items as $row) {
            $itemId = (int) ($row['item_id'] ?? 0);
            $quantity = filter_var($row['physical_quantity'] ?? null, FILTER_VALIDATE_INT);
            if ($itemId < 1 || $quantity === false || $quantity < 0) {
                throw new InventoryException('Stok fisik harus berupa bilangan bulat nol atau lebih.');
            }
            if (isset($seen[$itemId])) throw InventoryException::duplicateItem();
            $seen[$itemId] = true;
            $result[] = ['item_id' => $itemId, 'physical_quantity' => $quantity];
        }
        usort($result, fn (array $a, array $b) => $a['item_id'] <=> $b['item_id']);
        return $result;
    }
}
