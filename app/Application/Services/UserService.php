<?php

namespace App\Application\Services;

use App\Application\Contracts\UserRepository;
use App\Application\DTOs\PageResult;
use DomainException;

final readonly class UserService
{
    public function __construct(private UserRepository $repository) {}
    public function page(string $search, int $page): PageResult { return $this->repository->page($search, $page); }
    public function find(int $id): array { return $this->repository->find($id); }
    public function create(array $data): int { return $this->repository->create($data); }
    public function update(int $id, array $data): void { $this->repository->update($id, $data); }
    public function delete(int $id, int $actorId): void
    {
        if ($id === $actorId) throw new DomainException('Akun yang sedang digunakan tidak dapat dihapus.');
        $this->repository->delete($id);
    }
}
