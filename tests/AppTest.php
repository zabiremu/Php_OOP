<?php

declare(strict_types=1);

namespace Tests;

use App\Core\Logger;
use App\Core\Router;
use App\Core\Storage;
use App\Models\User;
use App\Repositories\UserRepository;
use App\Service\AppService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class AppTest extends TestCase
{
    public function testEnvAndConfigHelpersReturnExpectedValues(): void
    {
        $appName = config('app_name');

        $this->assertIsString($appName);
        $this->assertNotSame('', $appName);
        $this->assertSame(env('APP_NAME'), $appName);
        $this->assertNotNull(config('database.mysql.host'));
        $this->assertSame(STORAGE_PATH, storage_path());
    }

    public function testRepositoryAndServiceLayersAutoloadAndReturnData(): void
    {
        $repo = new UserRepository();
        $users = $repo->all();

        $this->assertNotEmpty($users);
        $this->assertInstanceOf(User::class, $users[0]);
        $this->assertInstanceOf(User::class, $repo->find(1));

        $service = new AppService($repo);
        $overview = $service->getOverview();

        $this->assertSame(config('app_name'), $overview['app_name']);
    }

    public function testRouterDispatchesWebRoutesAndNotFound(): void
    {
        $router = new Router();
        require ROUTES_PATH . '/web.php';

        $homeHtml = $router->dispatch('GET', '/');
        $this->assertStringContainsString((string) config('app_name'), $homeHtml);

        $healthJson = $router->dispatch('GET', '/health');
        $healthData = json_decode($healthJson, true);
        $this->assertIsArray($healthData);
        $this->assertSame('ok', $healthData['status'] ?? null);

        $notFoundHtml = $router->dispatch('GET', '/non-existent-route');
        $this->assertStringContainsString('404', $notFoundHtml);
    }

    public function testStorageWritesReadsAndDeletesFilesSafely(): void
    {
        $storage = new Storage();
        $file = 'test-sample.txt';

        $this->assertTrue($storage->put($file, 'hello'));
        $this->assertTrue($storage->append($file, ' world'));
        $this->assertTrue($storage->exists($file));
        $this->assertSame('hello world', $storage->get($file));
        $this->assertTrue($storage->delete($file));
        $this->assertFalse($storage->exists($file));

        $this->expectException(InvalidArgumentException::class);
        $storage->path('../.env');
    }

    public function testLoggerWritesLogEntryToStorageLogs(): void
    {
        $logName = 'test-app.log';
        $log = new Logger($logName);

        try {
            $this->assertTrue($log->info('Test entry', ['user_id' => 1]));
            $this->assertTrue(logger('Helper entry', ['ok' => true], 'debug', $logName));

            $contents = file_get_contents($log->getLogFile());
            $this->assertIsString($contents);
            $this->assertStringContainsString('[INFO] Test entry {"user_id":1}', $contents);
            $this->assertStringContainsString('[DEBUG] Helper entry {"ok":true}', $contents);
        } finally {
            if (is_file($log->getLogFile())) {
                unlink($log->getLogFile());
            }
        }
    }
}
