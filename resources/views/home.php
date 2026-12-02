<div class="card">
    <h1><?= e($app_name ?? 'PHP OOP Projects') ?></h1>
    <p><?= e($app_description ?? '') ?></p>
    <ul>
        <li><strong>Version:</strong> <?= e($app_version ?? '1.0.0') ?></li>
        <li><strong>Environment:</strong> <code><?= e($app_env ?? 'local') ?></code></li>
        <li><strong>PHP:</strong> <code><?= e($php_version ?? PHP_VERSION) ?></code></li>
        <li><strong>Timezone:</strong> <code><?= e($timezone ?? date_default_timezone_get()) ?></code></li>
    </ul>
    <p>Routes are defined in <code>routes/web.php</code>. Check <a href="<?= e(url('/health')) ?>"><code>/health</code></a>.</p>
</div>
