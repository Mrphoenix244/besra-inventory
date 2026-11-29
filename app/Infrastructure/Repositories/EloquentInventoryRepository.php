<?php

namespace App\Infrastructure\Repositories;

use App\Application\Contracts\InventoryRepository;
use App\Models\IncomingGood;
use App\Models\Item;
use App\Models\OutgoingGood;
use App\Models\StockMovement;
use App\Models\StockOpname;
use Illuminate\Database\Eloquent\ModelNotFoundException;

final class EloquentInventoryRepository implements InventoryRepository
{
    public function lockItem(int $itemId): array
    {
        $item = Item::query()->whereKey($itemId)->where('is_active', true)->lockForUpdate()->first();
        if (!$item) throw (new ModelNotFoundException)->setModel(Item::class, [$itemId]);
        return ['id' => $item->id, 'name' => $item->name, 'current_stock' => (int) $item->current_stock];
    }

    public function createIncoming(array $header, array $details): int
    {
        $transaction = IncomingGood::query()->create($header);
        $transaction->details()->createMany($details);
        return $transaction->id;
    }

    public function createOutgoing(array $header, array $details): int
    {
        $transaction = OutgoingGood::query()->create($header);
        $transaction->details()->createMany($details);
        return $transaction->id;
    }

    public function createStockOpname(array $header, array $details): int
    {
        $opname = StockOpname::query()->create($header);
        $opname->details()->createMany($details);
        return $opname->id;
    }

    public function changeStock(int $itemId, int $delta): int
    {
        $item = Item::query()->whereKey($itemId)->lockForUpdate()->firstOrFail();
        $next = (int) $item->current_stock + $delta;
        if ($next < 0) throw new \DomainException('Saldo stok tidak boleh negatif.');
        $item->update(['current_stock' => $next]);
        return $next;
    }

    public function addMovement(array $movement): void
    {
        StockMovement::query()->create($movement);
    }
}
