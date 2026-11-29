<?php

namespace Tests\Unit;

use App\Application\Contracts\DocumentNumberGenerator;
use App\Application\Contracts\InventoryRepository;
use App\Application\Contracts\UnitOfWork;
use App\Application\Services\InventoryService;
use App\Domain\Inventory\InventoryException;
use PHPUnit\Framework\TestCase;

class InventoryServiceTest extends TestCase
{
    public function test_outgoing_transaction_rejects_quantity_above_stock(): void
    {
        $repo = new FakeInventoryRepository(['id'=>1,'name'=>'Kertas A4','current_stock'=>5]);
        $service = new InventoryService($repo,new ImmediateUnitOfWork,new FixedNumber);
        $this->expectException(InventoryException::class);
        $service->recordOutgoing(['date'=>'2026-07-26','destination'=>'Operasional','items'=>[['item_id'=>1,'quantity'=>6]]],1);
        self::assertSame([], $repo->movements);
    }

    public function test_incoming_transaction_adds_stock_and_movement(): void
    {
        $repo = new FakeInventoryRepository(['id'=>1,'name'=>'Kertas A4','current_stock'=>5]);
        $service = new InventoryService($repo,new ImmediateUnitOfWork,new FixedNumber);
        $id = $service->recordIncoming(['date'=>'2026-07-26','supplier_id'=>1,'items'=>[['item_id'=>1,'quantity'=>4]]],1);
        self::assertSame(10,$id);
        self::assertSame(9,$repo->item['current_stock']);
        self::assertSame(4,$repo->movements[0]['quantity_in']);
        self::assertSame(9,$repo->movements[0]['balance']);
    }

    public function test_duplicate_item_is_rejected(): void
    {
        $service = new InventoryService(new FakeInventoryRepository(['id'=>1,'name'=>'Kertas A4','current_stock'=>5]),new ImmediateUnitOfWork,new FixedNumber);
        $this->expectException(InventoryException::class);
        $service->recordIncoming(['date'=>'2026-07-26','supplier_id'=>1,'items'=>[['item_id'=>1,'quantity'=>1],['item_id'=>1,'quantity'=>2]]],1);
    }
}

final class ImmediateUnitOfWork implements UnitOfWork { public function run(callable $operation): mixed { return $operation(); } }
final class FixedNumber implements DocumentNumberGenerator { public function next(string $type,string $date): string { return $type.'-202607-0001'; } }
final class FakeInventoryRepository implements InventoryRepository
{
    public array $movements=[];
    public function __construct(public array $item){}
    public function lockItem(int $itemId): array { return $this->item; }
    public function createIncoming(array $header,array $details): int { return 10; }
    public function createOutgoing(array $header,array $details): int { return 11; }
    public function createStockOpname(array $header,array $details): int { return 12; }
    public function changeStock(int $itemId,int $delta): int { $this->item['current_stock'] += $delta; return $this->item['current_stock']; }
    public function addMovement(array $movement): void { $this->movements[]=$movement; }
}
