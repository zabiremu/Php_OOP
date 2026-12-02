<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Interfaces\RepositoryInterface;
use App\Models\User;

class UserRepository implements RepositoryInterface
{
    /** @var array<int, User> */
    private array $users;

    public function __construct()
    {
        $this->users = [
            1 => new User(1, (string) config('app_author', 'Admin'), (string) config('app_email', 'admin@example.com')),
        ];
    }

    /**
     * @return array<int, User>
     */
    public function all(): array
    {
        return array_values($this->users);
    }

    public function find(int $id): ?User
    {
        return $this->users[$id] ?? null;
    }
}
