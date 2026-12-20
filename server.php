
<?php

// ShelfWise - local development server router.
// Run from the project root:
// php -S 127.0.0.1:8000 server.php

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';

// REST API requests go to FlightPHP.
if ($path === '/api' || str_starts_with($path, '/api/')) {

    // Normalize script information for FlightPHP routing.
    $_SERVER['SCRIPT_NAME'] = '/index.php';
    $_SERVER['PHP_SELF'] = '/index.php';
    unset($_SERVER['PATH_INFO']);

    require __DIR__ . '/backend/index.php';
    return true;
}

// Main frontend.
if ($path === '/' || $path === '/index.html') {
    require __DIR__ . '/frontend/index.html';
    return true;
}

// Swagger documentation.
if (str_starts_with($path, '/public/v1/docs/')) {
    $root = realpath(__DIR__ . '/backend/public');
    $file = __DIR__ . '/backend' . $path;
} else {
    // Frontend HTML, CSS, JS and other assets.
    $relativePath = str_starts_with($path, '/frontend/')
        ? substr($path, strlen('/frontend'))
        : $path;

    $root = realpath(__DIR__ . '/frontend');
    $file = __DIR__ . '/frontend' . $relativePath;
}

$resolved = realpath($file);

if (
    !$root ||
    !$resolved ||
    !is_file($resolved) ||
    !str_starts_with($resolved, $root . DIRECTORY_SEPARATOR)
) {
    http_response_code(404);
    echo 'Not found';
    return true;
}

if (strtolower(pathinfo($resolved, PATHINFO_EXTENSION)) === 'php') {
    require $resolved;
    return true;
}

$types = [
    'html' => 'text/html; charset=utf-8',
    'js'   => 'application/javascript; charset=utf-8',
    'css'  => 'text/css; charset=utf-8',
    'svg'  => 'image/svg+xml',
    'png'  => 'image/png',
    'jpg'  => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'json' => 'application/json',
    'ico'  => 'image/x-icon',
];

$extension = strtolower(pathinfo($resolved, PATHINFO_EXTENSION));

header('Content-Type: ' . ($types[$extension] ?? 'application/octet-stream'));

readfile($resolved);

return true;
