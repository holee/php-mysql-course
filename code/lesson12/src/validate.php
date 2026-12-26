<?php
declare(strict_types=1);

/** @return array{0: array, 1: array<string,string>} [ទិន្នន័យ, កំហុស] */
function validateProduct(array $input, array $categories): array
{
    $get = fn(string $k): string => is_string($input[$k] ?? null) ? trim($input[$k]) : '';
    $data = [
        'name' => $get('name'),
        'price' => $get('price'),
        'stock' => $get('stock'),
        'category_id' => $get('category_id'),
    ];
    $errors = [];

    if ($data['name'] === '' || mb_strlen($data['name']) > 150) {
        $errors['name'] = 'ឈ្មោះត្រូវមាន ១ ដល់ ១៥០ តួ';
    }
    if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', $data['price'])) {
        $errors['price'] = 'តម្លៃមិនត្រឹមត្រូវ ឧទាហរណ៍ 12.50';
    }
    if (!preg_match('/^\d{1,9}$/', $data['stock'])) {
        $errors['stock'] = 'ស្តុកត្រូវជាចំនួនគត់ចាប់ពី ០';
    }
    if (!isset($categories[$data['category_id']])) {
        $errors['category_id'] = 'សូមជ្រើសរើសប្រភេទ';
    }
    return [$data, $errors];
}
