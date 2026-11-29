<?php

namespace App\Infrastructure\Repositories;

use App\Application\Contracts\MasterDataRepository;
use App\Application\DTOs\PageResult;
use App\Models\Category;
use App\Models\Item;
use App\Models\Supplier;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Builder;

final class EloquentMasterDataRepository implements MasterDataRepository
{
    private function model(string $resource): string
    {
        return match ($resource) {
            'categories' => Category::class, 'units' => Unit::class,
            'suppliers' => Supplier::class, 'items' => Item::class,
            default => throw new \InvalidArgumentException('Data master tidak dikenal.'),
        };
    }

    public function page(string $resource, string $search, int $page, int $perPage = 10): PageResult
    {
        $model = $this->model($resource);
        $query = $model::query();
        if ($resource === 'items') $query->with(['category', 'unit']);
        if ($search !== '') {
            $query->where(function (Builder $q) use ($search, $resource) {
                $q->where('name', 'like', "%{$search}%");
                if (in_array($resource, ['items', 'suppliers'], true)) $q->orWhere('code', 'like', "%{$search}%");
            });
        }
        $paginator = $query->latest('id')->paginate($perPage, ['*'], 'page', max(1, $page))->withQueryString();
        return $this->pageResult($paginator, fn ($row) => $this->project($resource, $row));
    }

    public function options(string $resource): array
    {
        $model = $this->model($resource);
        $query = $model::query()->orderBy('name');
        if ($resource === 'items') $query->where('is_active', true);
        return $query->get()->map(fn ($row) => [
            'id' => $row->id, 'name' => $resource === 'units' ? "{$row->name} ({$row->symbol})" : $row->name,
            'code' => $row->code ?? null, 'stock' => $row->current_stock ?? null,
        ])->all();
    }

    public function find(string $resource, int $id): array
    {
        $model = $this->model($resource);
        return $this->project($resource, $model::query()->findOrFail($id), true);
    }

    public function create(string $resource, array $data): int
    {
        $model = $this->model($resource);
        return $model::query()->create($data)->id;
    }

    public function update(string $resource, int $id, array $data): void
    {
        $model = $this->model($resource);
        $model::query()->findOrFail($id)->update($data);
    }

    public function delete(string $resource, int $id): void
    {
        $model = $this->model($resource);
        $model::query()->findOrFail($id)->delete();
    }

    private function project(string $resource, $row, bool $raw = false): array
    {
        $base = ['id' => $row->id, 'name' => $row->name];
        return match ($resource) {
            'categories' => $base + ['description' => $row->description],
            'units' => $base + ['symbol' => $row->symbol],
            'suppliers' => $base + ['code' => $row->code, 'address' => $row->address, 'phone' => $row->phone],
            'items' => $base + [
                'code' => $row->code, 'category_id' => $row->category_id, 'unit_id' => $row->unit_id,
                'category' => $raw ? null : optional($row->category)->name,
                'unit' => $raw ? null : optional($row->unit)->symbol,
                'minimum_stock' => (int) $row->minimum_stock, 'current_stock' => (int) $row->current_stock,
                'is_active' => (bool) $row->is_active, 'description' => $row->description,
            ],
        };
    }

    private function pageResult($paginator, callable $project): PageResult
    {
        return new PageResult(
            array_map($project, $paginator->items()), $paginator->currentPage(), $paginator->lastPage(),
            $paginator->perPage(), $paginator->total(), $paginator->previousPageUrl(), $paginator->nextPageUrl()
        );
    }
}
