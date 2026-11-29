<?php

namespace App\Application\DTOs;

final readonly class PageResult
{
    public function __construct(
        public array $data,
        public int $currentPage,
        public int $lastPage,
        public int $perPage,
        public int $total,
        public ?string $previousUrl,
        public ?string $nextUrl,
    ) {}
}
