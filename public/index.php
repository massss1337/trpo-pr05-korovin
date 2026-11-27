<?php

$isLocal = PHP_SAPI === 'cli-server';

ini_set('display_errors', $isLocal ? '1' : '0');
error_reporting(E_ALL);

require_once __DIR__ . '/../src/functions.php';
require_once __DIR__ . '/../src/Model/Category.php';
require_once __DIR__ . '/../src/Model/Product.php';
require_once __DIR__ . '/../src/Service/CatalogService.php';

$appName = 'Каталог товаров';
$appVersion = '1.0';

$categories = [];
$products = [];
$totalCount = 0;
$averagePrice = 0.0;
$loadError = '';
$filterError = '';

$rawCategory = $_GET['category'] ?? '0';

if ($rawCategory === '') {
    $rawCategory = '0';
}

$categoryId = is_scalar($rawCategory)
    ? filter_var(
        $rawCategory,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 0]]
    )
    : false;

if ($categoryId === false) {
    $filterError = 'Некорректная категория. Выберите значение из списка.';
    $categoryId = 0;
}

try {
    $catalog = new CatalogService(
        __DIR__ . '/../dataset/products.json',
        __DIR__ . '/../dataset/categories.json'
    );

    $categories = $catalog->getCategories();
    $totalCount = count($catalog->getProducts());

    if ($categoryId !== 0 && !isset($categories[$categoryId])) {
        $filterError = 'Выбранная категория не найдена.';
    }

    if ($filterError === '') {
        $products = $catalog->filterByCategory($categoryId);
        $averagePrice = $catalog->calculateAveragePrice($products);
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
            <h2>Товары</h2>

            <?php if ($loadError !== ''): ?>
                <p class="error"><?= escapeHtml($loadError) ?></p>
            <?php else: ?>

                <form method="get" action="/" class="filter-form">
                    <div class="filter-field">
                        <label for="category">Категория</label>

                        <select id="category" name="category">
                            <option value="0">Все категории</option>

                            <?php foreach ($categories as $category): ?>
                                <option
                                    value="<?= $category->getId() ?>"
                                    <?= $categoryId === $category->getId()
                                        ? 'selected'
                                        : '' ?>
                                >
                                    <?= escapeHtml($category->getName()) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit">Применить</button>
                    <a href="/" class="reset-link">Сбросить</a>
                </form>

                <?php if ($filterError !== ''): ?>
                    <p class="error"><?= escapeHtml($filterError) ?></p>
                <?php else: ?>

                    <div class="catalog-summary">
                        <p>
                            Показано товаров:
                            <?= count($products) ?> из <?= $totalCount ?>
                        </p>
                        <p>Категорий в каталоге: <?= count($categories) ?></p>
                        <p>
                            Средняя цена показанных товаров:
                            <?= escapeHtml(formatPrice($averagePrice)) ?>
                        </p>
                    </div>

                    <?php if ($products === []): ?>
                        <p>Товары не найдены.</p>
                    <?php else: ?>
                        <div class="catalog-grid">
                            <?php foreach ($products as $product): ?>
                                <article class="product-card">
                                    <h3>
                                        <?= escapeHtml($product->getName()) ?>
                                    </h3>

                                    <p>ID: <?= $product->getId() ?></p>

                                    <p>
                                        Категория:
                                        <?= escapeHtml(
                                            $categories[
                                                $product->getCategoryId()
                                            ]->getName()
                                        ) ?>
                                    </p>

                                    <p class="price">
                                        <?= escapeHtml(
                                            formatPrice($product->getPrice())
                                        ) ?>
                                    </p>

                                    <span class="status <?= $product->isAvailable()
                                        ? 'available'
                                        : 'unavailable' ?>">
                                        <?= $product->isAvailable()
                                            ? 'Доступен'
                                            : 'Недоступен' ?>
                                    </span>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                <?php endif; ?>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>