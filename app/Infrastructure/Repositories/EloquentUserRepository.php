<?php

namespace App\Infrastructure\Repositories;

use App\Application\Contracts\UserRepository;
use App\Application\DTOs\PageResult;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

final class EloquentUserRepository implements UserRepository
{
    public function page(string $search, int $page, int $perPage = 10): PageResult
    {
        $query = User::query();
        if ($search !== '') $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
        $p = $query->latest('id')->paginate($perPage, ['*'], 'page', max(1, $page))->withQueryString();
        return new PageResult(
            array_map(fn ($u) => $this->project($u), $p->items()),
            $p->currentPage(), $p->lastPage(), $p->perPage(), $p->total(), $p->previousPageUrl(), $p->nextPageUrl()
        );
    }
    public function find(int $id): array { return $this->project(User::query()->findOrFail($id)); }
    public function create(array $data): int
    {
        $data['password'] = Hash::make($data['password']);
        return User::query()->create($data)->id;
    }
    public function update(int $id, array $data): void
    {
        if (empty($data['password'])) unset($data['password']);
        else $data['password'] = Hash::make($data['password']);
        User::query()->findOrFail($id)->update($data);
    }
    public function delete(int $id): void { User::query()->findOrFail($id)->delete(); }
    private function project(User $u): array
    {
        return ['id' => $u->id, 'name' => $u->name, 'email' => $u->email, 'role' => $u->role, 'is_active' => (bool) $u->is_active];
    }
}
