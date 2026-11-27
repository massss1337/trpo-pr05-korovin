<?php

class CatalogService
{
    private array $products = [];
    private array $categories = [];

    public function __construct(
        string $productsPath,
        string $categoriesPath
    ) {
        $categoryRows = loadJsonData($categoriesPath);

        foreach ($categoryRows as $row) {
            if (
                !is_array($row) ||
                !isset($row['id'], $row['name']) ||
                !is_int($row['id']) ||
                !is_string($row['name'])
            ) {
                throw new RuntimeException(
                    'Неверная структура данных категории.'
                );
            }

            $category = new Category($row['id'], $row['name']);

            $this->categories[$category->getId()] = $category;
        }

        $productRows = loadJsonData($productsPath);

        foreach ($productRows as $row) {
            if (
                !is_array($row) ||
                !isset(
                    $row['id'],
                    $row['name'],
                    $row['price'],
                    $row['category_id']
                ) ||
                !is_int($row['id']) ||
                !is_string($row['name']) ||
                (!is_int($row['price']) && !is_float($row['price'])) ||
                !is_int($row['category_id']) ||
                (isset($row['active']) && !is_bool($row['active']))
            ) {
                throw new RuntimeException(
                    'Неверная структура данных товара.'
                );
            }

            $product = new Product(
                $row['id'],
                $row['name'],
                (float) $row['price'],
                $row['category_id'],
                $row['active'] ?? true
            );

            if (!isset($this->categories[$product->getCategoryId()])) {
                throw new RuntimeException(
                    'У товара «' . $product->getName() .
                    '» указана неизвестная категория.'
                );
            }

            $this->products[] = $product;
        }
    }

    public function getProducts(): array
    {
        return $this->products;
    }

    public function getCategories(): array
    {
        return $this->categories;
    }

    public function filterByCategory(int $categoryId = 0): array
    {
        if ($categoryId === 0) {
            return $this->products;
        }

        $result = [];

        foreach ($this->products as $product) {
            if ($product->belongsToCategory($categoryId)) {
                $result[] = $product;
            }
        }

        return $result;
    }

    public function calculateAveragePrice(array $products): float
    {
        if ($products === []) {
            return 0.0;
        }

        $total = 0.0;

        foreach ($products as $product) {
            $total += $product->getPrice();
        }

        return round($total / count($products), 2);
    }
}