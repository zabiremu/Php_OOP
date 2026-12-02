<?php

declare(strict_types=1);

namespace App\Interfaces;

interface RepositoryInterface
{
    /**
     * @return array<int, mixed>
     */
    public function all(): array;

    public function find(int $id): mixed;
}
