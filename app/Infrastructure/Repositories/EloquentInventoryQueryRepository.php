<?php

namespace App\Infrastructure\Repositories;

use App\Application\Contracts\InventoryQueryRepository;
use App\Application\DTOs\PageResult;
use App\Models\IncomingGood;
use App\Models\Item;
use App\Models\OutgoingGood;
use App\Models\StockMovement;
use App\Models\StockOpname;
use App\Models\Supplier;

final class EloquentInventoryQueryRepository implements InventoryQueryRepository
{
    public function dashboard(): array
    {
        return [
            'total_items' => Item::query()->where('is_active', true)->count(),
            'total_stock' => (int) Item::query()->sum('current_stock'),
            'low_stock' => Item::query()->where('is_active', true)->whereColumn('current_stock', '<=', 'minimum_stock')->count(),
            'incoming_this_month' => IncomingGood::query()->whereMonth('date', now()->month)->whereYear('date', now()->year)->count(),
            'outgoing_this_month' => OutgoingGood::query()->whereMonth('date', now()->month)->whereYear('date', now()->year)->count(),
            'low_stock_items' => Item::query()->with('unit')->where('is_active', true)->whereColumn('current_stock', '<=', 'minimum_stock')
                ->orderBy('current_stock')->limit(8)->get()->map(fn ($i) => ['code'=>$i->code,'name'=>$i->name,'stock'=>(int)$i->current_stock,'minimum'=>(int)$i->minimum_stock,'unit'=>$i->unit->symbol])->all(),
            'recent_movements' => StockMovement::query()->with(['item','user'])->latest('occurred_at')->limit(8)->get()->map(fn ($m) => [
                'reference_number'=>$m->reference_number,'item'=>$m->item->name,'type'=>$m->type,
                'in'=>(int)$m->quantity_in,'out'=>(int)$m->quantity_out,'balance'=>(int)$m->balance,
                'occurred_at'=>$m->occurred_at->format('d/m/Y H:i'),'user'=>$m->user->name,
            ])->all(),
        ];
    }

    public function itemsForTransaction(): array
    {
        return Item::query()->with('unit')->where('is_active', true)->orderBy('name')->get()->map(fn ($i) => [
            'id'=>$i->id,'code'=>$i->code,'name'=>$i->name,'stock'=>(int)$i->current_stock,'unit'=>$i->unit->symbol,
        ])->all();
    }
    public function suppliers(): array
    {
        return Supplier::query()->orderBy('name')->get(['id','code','name'])->toArray();
    }

    public function transactions(string $type, array $filters, int $page): PageResult
    {
        $model = $type === 'incoming' ? IncomingGood::class : OutgoingGood::class;
        $query = $model::query()->with($type === 'incoming' ? ['supplier','user'] : ['user'])->withCount('details');
        $this->period($query, $filters);
        if (!empty($filters['search'])) $query->where('number', 'like', '%'.$filters['search'].'%');
        $p = $query->latest('date')->latest('id')->paginate(10, ['*'], 'page', max(1, $page))->withQueryString();
        return $this->pageResult($p, fn ($row) => [
            'id'=>$row->id,'number'=>$row->number,'date'=>$row->date->format('d/m/Y'),
            'partner'=>$type === 'incoming' ? $row->supplier->name : $row->destination,
            'details_count'=>$row->details_count,'user'=>$row->user->name,
        ]);
    }

    public function transaction(string $type, int $id): array
    {
        $model = $type === 'incoming' ? IncomingGood::class : OutgoingGood::class;
        $row = $model::query()->with([$type === 'incoming' ? 'supplier' : 'user', 'user', 'details.item.unit'])->findOrFail($id);
        return [
            'id'=>$row->id,'number'=>$row->number,'date'=>$row->date->format('d/m/Y'),
            'partner'=>$type === 'incoming' ? $row->supplier->name : $row->destination,
            'user'=>$row->user->name,'note'=>$row->note,
            'details'=>$row->details->map(fn ($d) => ['code'=>$d->item->code,'name'=>$d->item->name,'quantity'=>(int)$d->quantity,'unit'=>$d->item->unit->symbol])->all(),
        ];
    }

    public function stockOpnames(array $filters, int $page): PageResult
    {
        $query = StockOpname::query()->with('user')->withCount('details');
        $this->period($query, $filters);
        $p = $query->latest('date')->latest('id')->paginate(10, ['*'], 'page', max(1, $page))->withQueryString();
        return $this->pageResult($p, fn ($r) => ['id'=>$r->id,'number'=>$r->number,'date'=>$r->date->format('d/m/Y'),'user'=>$r->user->name,'details_count'=>$r->details_count]);
    }

    public function stockOpname(int $id): array
    {
        $r = StockOpname::query()->with(['user','details.item.unit'])->findOrFail($id);
        return ['id'=>$r->id,'number'=>$r->number,'date'=>$r->date->format('d/m/Y'),'user'=>$r->user->name,'note'=>$r->note,
            'details'=>$r->details->map(fn ($d)=>['code'=>$d->item->code,'name'=>$d->item->name,'system'=>(int)$d->system_quantity,'physical'=>(int)$d->physical_quantity,'difference'=>(int)$d->difference,'unit'=>$d->item->unit->symbol])->all()];
    }

    public function movements(array $filters, int $page): PageResult
    {
        $query = StockMovement::query()->with(['item.unit','user']);
        if (!empty($filters['item_id'])) $query->where('item_id', $filters['item_id']);
        if (!empty($filters['type'])) $query->where('type', $filters['type']);
        $this->period($query, $filters, 'occurred_at');
        $p = $query->latest('occurred_at')->latest('id')->paginate(15, ['*'], 'page', max(1, $page))->withQueryString();
        return $this->pageResult($p, fn ($m) => [
            'date'=>$m->occurred_at->format('d/m/Y H:i'),'reference'=>$m->reference_number,'item'=>$m->item->name,
            'unit'=>$m->item->unit->symbol,'type'=>$m->type,'in'=>(int)$m->quantity_in,'out'=>(int)$m->quantity_out,
            'balance'=>(int)$m->balance,'user'=>$m->user->name,
        ]);
    }

    public function stockReport(array $filters): array
    {
        $query = Item::query()->with(['category','unit'])->orderBy('name');
        if (!empty($filters['search'])) $query->where(fn($q)=>$q->where('name','like','%'.$filters['search'].'%')->orWhere('code','like','%'.$filters['search'].'%'));
        if (!empty($filters['low_stock'])) $query->whereColumn('current_stock','<=','minimum_stock');
        return $query->get()->map(fn($i)=>['code'=>$i->code,'name'=>$i->name,'category'=>$i->category->name,'unit'=>$i->unit->symbol,'stock'=>(int)$i->current_stock,'minimum'=>(int)$i->minimum_stock,'status'=>$i->current_stock <= $i->minimum_stock ? 'Stok Minimum' : 'Aman'])->all();
    }

    public function transactionReport(string $type, array $filters): array
    {
        $model = $type === 'incoming' ? IncomingGood::class : OutgoingGood::class;
        $query = $model::query()->with([$type === 'incoming' ? 'supplier' : 'user','user','details.item.unit']);
        $this->period($query, $filters);
        return $query->orderBy('date')->get()->map(fn($r)=>[
            'number'=>$r->number,'date'=>$r->date->format('d/m/Y'),
            'partner'=>$type === 'incoming' ? $r->supplier->name : $r->destination,'user'=>$r->user->name,
            'details'=>$r->details->map(fn($d)=>['item'=>$d->item->name,'quantity'=>(int)$d->quantity,'unit'=>$d->item->unit->symbol])->all(),
        ])->all();
    }

    private function period($query, array $filters, string $column = 'date'): void
    {
        if (!empty($filters['from'])) $query->whereDate($column, '>=', $filters['from']);
        if (!empty($filters['to'])) $query->whereDate($column, '<=', $filters['to']);
    }
    private function pageResult($p, callable $project): PageResult
    {
        return new PageResult(array_map($project,$p->items()),$p->currentPage(),$p->lastPage(),$p->perPage(),$p->total(),$p->previousPageUrl(),$p->nextPageUrl());
    }
}
