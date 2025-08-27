<?php
namespace App\Services;

use Monolog\Handler\RotatingFileHandler;
use Monolog\Handler\StreamHandler;
use Monolog\Level;
use Monolog\Logger;

class LoggerFactory
{
    private static ?Logger $logger = null;

    public static function getLogger(): Logger
    {
        if (self::$logger instanceof Logger) {
            return self::$logger;
        }
        $name = 'app';
        $logger = new Logger($name);

        $logDir = dirname(__DIR__, 2) . '/storage/logs';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0775, true);
        }
        $logFile = $logDir . '/app.log';

        try {
            $handler = new RotatingFileHandler($logFile, 7, Level::Info);
        } catch (\Throwable $e) {
            $handler = new StreamHandler('php://stderr', Level::Info);
        }
        $logger->pushHandler($handler);
        self::$logger = $logger;
        return self::$logger;
    }
}
