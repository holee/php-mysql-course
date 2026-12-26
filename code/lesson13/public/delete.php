<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/bootstrap.php';
requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('អនុញ្ញាតតែ POST');
}

try {
    $repo->delete((int) ($_POST['id'] ?? 0));
} catch (PDOException $e) {
    if ($e->getCode() !== '23000') {
        throw $e;
    }
    http_response_code(409);
    exit('លុបមិនបាន ព្រោះផលិតផលនេះមានក្នុងការបញ្ជាទិញ');
}
redirect('index.php');
