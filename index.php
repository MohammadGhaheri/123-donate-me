<?php
declare(strict_types=1);

$publicIndex = __DIR__ . '/public/index.php';

if (!is_file($publicIndex)) {
    http_response_code(500);
    echo 'Bijack Donate error: public/index.php was not found. Please upload the full package structure.';
    exit;
}

require $publicIndex;
