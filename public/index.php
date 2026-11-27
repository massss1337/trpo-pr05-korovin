<?php

$isLocal = PHP_SAPI === 'cli-server';

ini_set('display_errors', $isLocal ? '1' : '0');
error_reporting(E_ALL);

require_once __DIR__ . '/../src/functions.php';

$appName = 'Каталог товаров';
$appVersion = '0.1';

$products = [];
$categories = [];
$loadError = '';

try {
    $products = loadJsonData(__DIR__ . '/../dataset/products.json');
    $categories = loadJsonData(__DIR__ . '/../dataset/categories.json');
} catch (RuntimeException $exception) {
    $loadError = $exception->getMessage();
}

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escapeHtml($appName) ?></title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <header>
        <h1><?= escapeHtml($appName) ?></h1>
        <p>Практическая работа №5</p>
        <p>Версия приложения: <?= escapeHtml($appVersion) ?></p>
    </header>

    <main>
        <section>
            <h2>Данные каталога</h2>

            <?php if ($loadError !== ''): ?>
                <p class="error"><?= escapeHtml($loadError) ?></p>
            <?php else: ?>
                <p>Товаров в наборе: <?= count($products) ?></p>
                <p>Категорий: <?= count($categories) ?></p>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>