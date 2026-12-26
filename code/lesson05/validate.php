<?php
declare(strict_types=1);

const YEARS = ['1' => 'ឆ្នាំទី ១', '2' => 'ឆ្នាំទី ២', '3' => 'ឆ្នាំទី ៣', '4' => 'ឆ្នាំទី ៤'];

/** អានទិន្នន័យជាខ្សែអក្សរ ទោះអ្នកប្រើផ្ញើអារេក៏ដោយ */
function field(array $source, string $key): string
{
    $value = $source[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

/** @return array<string,string> កូនសោជាឈ្មោះប្រអប់ តម្លៃជាសារកំហុស */
function validateRegistration(array $data): array
{
    $errors = [];

    if ($data['name'] === '') {
        $errors['name'] = 'សូមបញ្ចូលឈ្មោះ';
    } elseif (mb_strlen($data['name']) > 100) {
        $errors['name'] = 'ឈ្មោះវែងពេក (អតិបរមា ១០០ តួ)';
    }

    if (filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'អ៊ីមែលមិនត្រឹមត្រូវ';
    }

    $range = ['options' => ['min_range' => 16, 'max_range' => 80]];
    if (filter_var($data['age'], FILTER_VALIDATE_INT, $range) === false) {
        $errors['age'] = 'អាយុត្រូវជាចំនួនគត់ពី ១៦ ដល់ ៨០';
    }

    if (!array_key_exists($data['year'], YEARS)) {
        $errors['year'] = 'សូមជ្រើសរើសឆ្នាំសិក្សា';
    }

    return $errors;
}
