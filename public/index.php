<?php


declare(strict_types=1);

// Ensure errors are visible in local dev
if (!headers_sent()) {
    header('X-Frame-Options: SAMEORIGIN');
    header('X-CONTENT-TYPE-OPTIONS: nosniff');
}

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../includes/config.php';

// --------- Simple API Router and Helpers


$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

//var_dump($uri);

session_start();


//switch ($uri) {
//    case '/health':
//        header('Content-Type: application/json');
//        echo json_encode(['status' => 'ok']);
//        break;
//    default:
//        // Example: render a simple page or hand off to your app
//        echo '<h1>SEO Thing</h1><p>App is up. Build your routing here</p>';
//        break;
//
//}


function json(array $data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);
    exit;


}

