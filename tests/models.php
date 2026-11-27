<?php

error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once __DIR__ . '/../src/Model/Category.php';
require_once __DIR__ . '/../src/Model/Product.php';

function checkModel(bool $condition, string $description): void
{
    if (!$condition) {
        throw new RuntimeException('ОШИБКА: ' . $description);
    }

    echo 'ПРОЙДЕНО: ' . $description . PHP_EOL;
}

$category = new Category(2, 'Оборудование');

$product = new Product(
    1,
    'Проверочный товар',
    1000.0,
    $category->getId()
);

checkModel(
    $product->belongsToCategory(2) &&
    !$product->belongsToCategory(1),
    'Связь товара с категорией'
);

checkModel(
    $product->calculateTotal(3) === 3000.0,
    'Стоимость трёх единиц товара'
);

checkModel(
    $product->calculateDiscountPrice(10) === 900.0,
    'Цена со скидкой 10 процентов'
);

checkModel(
    $product->isAvailable(),
    'Доступность активного товара'
);

$product->deactivate();

checkModel(
    !$product->isAvailable(),
    'Снятие товара с продажи'
);

$invalidPriceRejected = false;

try {
    new Product(2, 'Некорректный товар', -100.0, 2);
} catch (InvalidArgumentException $exception) {
    $invalidPriceRejected = true;
}

checkModel(
    $invalidPriceRejected,
    'Запрет создания товара с отрицательной ценой'
);

echo 'Все проверки моделей пройдены.' . PHP_EOL;