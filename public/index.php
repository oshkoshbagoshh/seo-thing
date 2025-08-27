<?php


declare(strict_types=1);

// Ensure errors are visible in local dev
if (!headers_sent()) {
    header('X-Frame-Options: SAMEORIGIN');
    header('X-CONTENT-TYPE-OPTIONS: nosniff');
}

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../includes/config.php';

// Basic Router placeholder

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

switch ($uri) {
    case '/health':
        header('Content-Type: application/json');
        echo json_encode(['status' => 'ok']);
        break;
    default:
        // Example: render a simple page or hand off to your app
        echo '<h1>SEO Thing</h1><p>App is up. Build your routing here</p>';
        break;

}
