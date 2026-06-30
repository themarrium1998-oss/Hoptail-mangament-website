<?php

$baseDir = dirname(__DIR__);
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$requestPath = rawurldecode($requestPath);
$requestPath = $requestPath === '' ? '/' : $requestPath;

$pathsToTry = [];

if ($requestPath === '/' || $requestPath === '') {
    $pathsToTry[] = 'home.php';
} else {
    $candidate = ltrim($requestPath, '/');
    $pathsToTry[] = $candidate;

    if (pathinfo($candidate, PATHINFO_EXTENSION) === '') {
        $pathsToTry[] = $candidate . '.php';
        $pathsToTry[] = $candidate . '/index.php';
    }
}

foreach ($pathsToTry as $relativePath) {
    $fullPath = $baseDir . '/' . ltrim($relativePath, '/');

    if (file_exists($fullPath) && is_file($fullPath)) {
        $extension = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));

        if ($extension === 'php') {
            include $fullPath;
            exit;
        }

        $mimeTypes = [
            'css' => 'text/css; charset=utf-8',
            'js' => 'application/javascript; charset=utf-8',
            'json' => 'application/json; charset=utf-8',
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
            'webp' => 'image/webp',
            'avif' => 'image/avif',
            'ico' => 'image/x-icon',
            'txt' => 'text/plain; charset=utf-8',
            'html' => 'text/html; charset=utf-8'
        ];

        $contentType = $mimeTypes[$extension] ?? 'application/octet-stream';
        header('Content-Type: ' . $contentType);
        readfile($fullPath);
        exit;
    }
}

http_response_code(404);
echo 'Page not found';
