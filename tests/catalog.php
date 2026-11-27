<?php

error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once __DIR__ . '/../src/functions.php';
require_once __DIR__ . '/../src/Model/Category.php';
require_once __DIR__ . '/../src/Model/Product.php';
require_once __DIR__ . '/../src/Service/CatalogService.php';

function checkCatalog(bool $condition, string $description): void
{
    if (!$condition) {
        throw new RuntimeException('ОШИБКА: ' . $description);
    }

    echo 'ПРОЙДЕНО: ' . $description . PHP_EOL;
}

$productsPath = __DIR__ . '/../dataset/products.json';
$categoriesPath = __DIR__ . '/../dataset/categories.json';

$catalog = new CatalogService($productsPath, $categoriesPath);

$products = $catalog->getProducts();
$categories = $catalog->getCategories();

checkCatalog(count($products) === 12, 'Загружены все 12 товаров');
checkCatalog(count($categories) === 3, 'Загружены все 3 категории');

$productsById = [];

foreach ($products as $product) {
    $productsById[$product->getId()] = $product;
}

$sourceProducts = loadJsonData($productsPath);

foreach ($sourceProducts as $row) {
    $product = $productsById[$row['id']] ?? null;

    checkCatalog(
        $product instanceof Product &&
        $product->getName() === trim($row['name']) &&
        abs($product->getPrice() - (float) $row['price']) < 0.001 &&
        $product->getCategoryId() === $row['category_id'] &&
        $product->isAvailable() === ($row['active'] ?? true),
        'Поля товара №' . $row['id'] . ' соответствуют JSON'
    );
}

$expectedAverages = [
    1 => 1330.25,
    2 => 1055.25,
    3 => 1192.75,
];

foreach ($expectedAverages as $categoryId => $expectedAverage) {
    $filteredProducts = $catalog->filterByCategory($categoryId);

    checkCatalog(
        count($filteredProducts) === 4 &&
        abs(
            $catalog->calculateAveragePrice($filteredProducts) -
            $expectedAverage
        ) < 0.001,
        'Фильтр и средняя цена категории №' . $categoryId
    );
}

checkCatalog(
    abs($catalog->calculateAveragePrice($products) - 1192.75) < 0.001,
    'Средняя цена всего каталога'
);

checkCatalog(
    $catalog->filterByCategory(999) === [],
    'Пустой результат для неизвестной категории'
);

checkCatalog(
    $catalog->calculateAveragePrice([]) === 0.0,
    'Средняя цена пустого списка'
);

$invalidQuantityRejected = false;

try {
    $products[0]->calculateTotal(0);
} catch (InvalidArgumentException $exception) {
    $invalidQuantityRejected = true;
}

checkCatalog(
    $invalidQuantityRejected,
    'Запрет нулевого количества'
);

$invalidDiscountRejected = false;

try {
    $products[0]->calculateDiscountPrice(101);
} catch (InvalidArgumentException $exception) {
    $invalidDiscountRejected = true;
}

checkCatalog(
    $invalidDiscountRejected,
    'Запрет скидки больше 100 процентов'
);

$tempPath = tempnam(sys_get_temp_dir(), 'trpo-pr05-');

if ($tempPath === false) {
    throw new RuntimeException('Не удалось создать временный файл.');
}

try {
    $temporaryRows = [
        [
            'id' => 101,
            'name' => 'Товар без поля active',
            'price' => 0.0,
            'category_id' => 1,
        ],
        [
            'id' => 102,
            'name' => 'Товар с пустым active',
            'price' => 100.0,
            'category_id' => 1,
            'active' => null,
        ],
    ];

    file_put_contents(
        $tempPath,
        json_encode(
            $temporaryRows,
            JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
        )
    );

    $temporaryCatalog = new CatalogService($tempPath, $categoriesPath);
    $temporaryProducts = $temporaryCatalog->getProducts();

    checkCatalog(
        $temporaryProducts[0]->isAvailable(),
        'Отсутствующее поле active получает значение true'
    );

    checkCatalog(
        $temporaryProducts[1]->isAvailable(),
        'Пустое поле active получает значение true'
    );

    file_put_contents($tempPath, '[]');

    $emptyCatalog = new CatalogService($tempPath, $categoriesPath);

    checkCatalog(
        $emptyCatalog->getProducts() === [] &&
        $emptyCatalog->calculateAveragePrice(
            $emptyCatalog->getProducts()
        ) === 0.0,
        'Обработка пустого каталога'
    );
} finally {
    unlink($tempPath);
}

echo 'Все проверки каталога пройдены.' . PHP_EOL;