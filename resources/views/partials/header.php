<header class="site-header">
    <div class="container">
        <a class="brand" href="<?= e(url('/')) ?>"><?= e($app_name ?? config('app_name', 'PHP OOP Projects')) ?></a>
        <nav class="nav">
            <a href="<?= e(url('/')) ?>">Home</a>
            <a href="<?= e(url('/health')) ?>">Health</a>
        </nav>
    </div>
</header>
