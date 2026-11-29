<?php

namespace App\Application\Contracts;

interface DocumentNumberGenerator
{
    public function next(string $type, string $date): string;
}
