<?php
declare(strict_types=1);

namespace App\Model;

final class ProductValidator
{
    /** @return array<string,string> */
    public function validate(array $data): array
    {
        $errors = [];
        $name = $data['name'] ?? '';
        if ($name === '' || mb_strlen($name) > 150) {
            $errors['name'] = 'ឈ្មោះត្រូវមាន ១ ដល់ ១៥០ តួ';
        }
        if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', $data['price'] ?? '')) {
            $errors['price'] = 'តម្លៃមិនត្រឹមត្រូវ';
        }
        if (!preg_match('/^\d{1,9}$/', $data['stock'] ?? '')) {
            $errors['stock'] = 'ស្តុកត្រូវជាចំនួនគត់ចាប់ពី ០';
        }
        return $errors;
    }
}
