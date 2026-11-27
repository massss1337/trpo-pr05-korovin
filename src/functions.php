<?php

function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function loadJsonData(string $path): array
{
    if (!is_file($path) || !is_readable($path)) {
        throw new RuntimeException(
            'Файл ' . basename($path) . ' отсутствует или недоступен.'
        );
    }

    $contents = file_get_contents($path);

    if ($contents === false) {
        throw new RuntimeException(
            'Не удалось прочитать файл ' . basename($path) . '.'
        );
    }

    try {
        $data = json_decode($contents, true, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException $exception) {
        throw new RuntimeException(
            'В файле ' . basename($path) . ' содержится некорректный JSON.'
        );
    }

    if (!is_array($data)) {
        throw new RuntimeException(
            'Файл ' . basename($path) . ' должен содержать массив данных.'
        );
    }

    return $data;
}

function formatPrice(float $price): string
{
    return number_format($price, 2, ',', ' ') . ' ₽';
}