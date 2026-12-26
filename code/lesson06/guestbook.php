<?php
declare(strict_types=1);

const DATA_FILE = __DIR__ . '/data/messages.json';
const UPLOAD_DIR = __DIR__ . '/public/uploads';
const MAX_SIZE = 2 * 1024 * 1024; // 2 MB
const IMAGE_TYPES = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp',
];

function loadMessages(): array
{
    if (!is_file(DATA_FILE)) {
        return [];
    }
    return json_decode(file_get_contents(DATA_FILE), true, flags: JSON_THROW_ON_ERROR);
}

function saveMessage(string $name, string $text, ?string $photo): void
{
    if (!is_dir(dirname(DATA_FILE))) {
        mkdir(dirname(DATA_FILE), 0755, true);
    }
    $messages = loadMessages();
    array_unshift($messages, [
        'name' => $name,
        'text' => $text,
        'photo' => $photo,
        'time' => date('Y-m-d H:i'),
    ]);
    $json = json_encode(
        $messages,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
    );
    file_put_contents(DATA_FILE, $json, LOCK_EX);
}

/** ពិនិត្យឯកសារ។ ឱ្យ [កន្ទុយ, កំហុស] */
function checkImage(array $file): array
{
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return [null, 'ការផ្ទុកឡើងបរាជ័យ'];
    }
    if ($file['size'] > MAX_SIZE) {
        return [null, 'រូបភាពធំជាង 2 MB'];
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset(IMAGE_TYPES[$mime])) {
        return [null, 'ទទួលតែ JPG, PNG ឬ WebP'];
    }
    return [IMAGE_TYPES[$mime], null];
}
