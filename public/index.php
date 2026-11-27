<?php

$isLocal = PHP_SAPI === 'cli-server';

ini_set('display_errors', $isLocal ? '1' : '0');
error_reporting(E_ALL);

require_once __DIR__ . '/../src/functions.php';
require_once __DIR__ . '/../src/Model/Category.php';
require_once __DIR__ . '/../src/Model/Product.php';

$appName = 'Каталог товаров';
$appVersion = '0.2';

$products = [];
$categories = [];
$loadError = '';

try {
    $categoryRows = loadJsonData(__DIR__ . '/../dataset/categories.json');

    foreach ($categoryRows as $row) {
        $category = new Category(
            (int) ($row['id'] ?? 0),
            (string) ($row['name'] ?? '')
        );

        $categories[$category->getId()] = $category;
    }

    $productRows = loadJsonData(__DIR__ . '/../dataset/products.json');

    foreach ($productRows as $row) {
        $product = new Product(
            (int) ($row['id'] ?? 0),
            (string) ($row['name'] ?? ''),
            (float) ($row['price'] ?? -1),
            (int) ($row['category_id'] ?? 0),
            (bool) ($row['active'] ?? true)
        );

        if (!isset($categories[$product->getCategoryId()])) {
            throw new RuntimeException(
                'У товара «' . $product->getName() . '» указана неизвестная категория.'
            );
        }

        $products[] = $product;
    }
} catch (RuntimeException | InvalidArgumentException $exception) {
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