<?php

namespace App\Application\Contracts;

interface UnitOfWork
{
    public function run(callable $operation): mixed;
}
