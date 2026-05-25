<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli-server') {
    return;
}

$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$filePath = __DIR__ . $requestUri;

if ($requestUri !== '/' && file_exists($filePath) && is_file($filePath)) {
    return false;
}

require_once __DIR__ . '/index.php';
