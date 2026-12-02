<?php

declare(strict_types=1);

namespace App\Service;

use App\Interfaces\RepositoryInterface;
use App\Repositories\UserRepository;

class AppService
{
    private RepositoryInterface $users;

    public function __construct(?RepositoryInterface $users = null)
    {
        $this->users = $users ?? new UserRepository();
    }

    /**
     * @return array<string, mixed>
     */
    public function getOverview(): array
    {
        return [
            'app_name'        => config('app_name', 'PHP OOP Projects'),
            'app_env'         => config('app_env', 'local'),
            'app_version'     => config('app_version', '1.0.0'),
            'app_description' => config('app_description', ''),
            'timezone'        => date_default_timezone_get(),
            'php_version'     => PHP_VERSION,
            'users'           => $this->users->all(),
        ];
    }
}
