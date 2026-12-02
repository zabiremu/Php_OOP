<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Service\AppService;

class HomeController extends Controller
{
    private AppService $appService;

    public function __construct(?AppService $appService = null)
    {
        $this->appService = $appService ?? new AppService();
    }

    public function index(): string
    {
        return $this->view('home', $this->appService->getOverview());
    }

    public function health(): string
    {
        return $this->json([
            'status'      => 'ok',
            'app'         => config('app_name'),
            'environment' => config('app_env'),
            'timestamp'   => date(DATE_ATOM),
        ]);
    }
}
