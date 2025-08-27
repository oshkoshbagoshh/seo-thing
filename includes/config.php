<?php
/***
 *
 *  Application Configuration stuff
 *
 */

// Load environment if present
$projectRoot = dirname(__DIR__);
$autoload = $projectRoot . '/vendor/autoload.php';
if (file_exists($autoload)) {
    require_once $autoload;
    if (class_exists(\Dotenv\Dotenv::class)) {
        // Load from project root
        $dotenv = \Dotenv\Dotenv::createImmutable($projectRoot);
        $dotenv->safeLoad();
    }
}

// Helpers to read env with default
if (!function_exists('env')) {
    function env(string $key, $default = null)
    {
        $val = getenv($key);
        if ($val === false) {
            return $default;
        }
        return $val;
    }
}

define('DB_HOST', env('DB_HOST', '127.0.0.1'));
define('DB_PORT', env('DB_PORT', '3306'));
define('DB_NAME', env('DB_NAME', 'seothing_db'));
define('DB_USER', env('DB_USER', 'root'));
define('DB_PASS', env('DB_PASS', ''));
define('CHARSET', env('DB_CHARSET', 'utf8mb4'));

define('APP_ENV', env('APP_ENV', 'local'));
define('APP_DEBUG', env('APP_DEBUG', 'true'));
define('APP_URL', env('APP_URL', 'http://localhost'));

define('REDIS_HOST', env('REDIS_HOST', '127.0.0.1'));
define('REDIS_PASSWORD', env('REDIS_PASSWORD', ''));
define('REDIS_PORT', env('REDIS_PORT', '6379'));

// Mail
define('MAIL_MAILER', env('MAIL_MAILER', 'smtp'));
define('MAIL_HOST', env('MAIL_HOST', '127.0.0.1'));
define('MAIL_PORT', env('MAIL_PORT', '2525'));
define('MAIL_USERNAME', env('MAIL_USERNAME', 'zztest@example.com'));
define('MAIL_PASSWORD', env('MAIL_PASSWORD', ''));
define('MAIL_ENCRYPTION', env('MAIL_ENCRYPTION', ''));

// AWS
define('AWS_ACCESS_KEY_ID', env('AWS_ACCESS_KEY_ID', ''));
define('AWS_SECRET_ACCESS_KEY', env('AWS_SECRET_ACCESS_KEY', ''));
define('AWS_DEFAULT_REGION', env('AWS_DEFAULT_REGION', 'us-east-1'));
define('AWS_BUCKET', env('AWS_BUCKET', ''));
define('AWS_USE_PATH_STYLE_ENDPOINT', filter_var(env('AWS_USE_PATH_STYLE_ENDPOINT', 'false'), FILTER_VALIDATE_BOOLEAN));

// Misc
define('MY_NAME', env('MY_NAME', 'AJ'));

// Pexels API
define('PEXELS_API_KEY', env('PEXELS_API_KEY', ''));

// Slack webhook
define('SLACK_WEB_HOOK_URL', env('SLACK_WEB_HOOK_URL', ''));

// Stripe keys
define('PUBLIC_STRIPE_API_KEY', env('PUBLIC_STRIPE_API_KEY', ''));
define('STRIPE_TEST_API_KEY', env('STRIPE_TEST_API_KEY', ''));

// Calendly link
define('AJ_CALENDLY_LINK', env('AJ_CALENDLY_LINK', ''));

// Google OAuth credentials
define('GOOGLE_CLIENT_ID', env('GOOGLE_CLIENT_ID', ''));
define('GOOGLE_CLIENT_SECRET', env('GOOGLE_CLIENT_SECRET', ''));
define('GOOGLE_REDIRECT_URI', env('GOOGLE_REDIRECT_URI', 'http://localhost:8000/auth/google/callback'));

// TODO: create a helper function that checks if we're in build / staging vs. prod and changes these
