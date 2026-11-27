<?php

class Product
{
    private int $id;
    private string $name;
    private float $price;
    private int $categoryId;
    private bool $active;

    public function __construct(
        int $id,
        string $name,
        float $price,
        int $categoryId,
        bool $active = true
    ) {
        $name = trim($name);

        if ($id <= 0) {
            throw new InvalidArgumentException(
                'Идентификатор товара должен быть положительным.'
            );
        }

        if ($name === '') {
            throw new InvalidArgumentException(
                'Название товара не должно быть пустым.'
            );
        }

        if (!is_finite($price) || $price < 0) {
            throw new InvalidArgumentException(
                'Цена должна быть конечным неотрицательным числом.'
            );
        }

        if ($categoryId <= 0) {
            throw new InvalidArgumentException(
                'Идентификатор категории должен быть положительным.'
            );
        }

        $this->id = $id;
        $this->name = $name;
        $this->price = $price;
        $this->categoryId = $categoryId;
        $this->active = $active;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getCategoryId(): int
    {
        return $this->categoryId;
    }

    public function isAvailable(): bool
    {
        return $this->active;
    }

    public function belongsToCategory(int $categoryId): bool
    {
        return $this->categoryId === $categoryId;
    }

    public function calculateTotal(int $quantity): float
    {
        if ($quantity < 1) {
            throw new InvalidArgumentException(
                'Количество товара должно быть положительным.'
            );
        }

        return round($this->price * $quantity, 2);
    }

    public function calculateDiscountPrice(float $discountPercent): float
    {
        if (
            !is_finite($discountPercent) ||
            $discountPercent < 0 ||
            $discountPercent > 100
        ) {
            throw new InvalidArgumentException(
                'Скидка должна находиться в диапазоне от 0 до 100 процентов.'
            );
        }

        return round($this->price * (1 - $discountPercent / 100), 2);
    }

    public function deactivate(): void
    {
        $this->active = false;
    }
}