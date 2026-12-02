<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? $app_name ?? config('app_name', 'PHP OOP Projects')) ?></title>
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
</head>
<body>
    <?= partial('partials.header', ['app_name' => $app_name ?? config('app_name')]) ?>

    <main class="main-content">
        <div class="container">
            <?= $content ?? '' ?>
        </div>
    </main>

    <?= partial('partials.footer') ?>
    <script src="<?= e(asset('js/app.js')) ?>" defer></script>
</body>
</html>
