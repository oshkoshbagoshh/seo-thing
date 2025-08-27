<?php

// Database helper for establishing a single mysqli connection
// No queries are executed on include; use db() to get the connection.
require_once __DIR__ . '/config.php';

/**
 * Get a shared mysqli connection.
 * Throws RuntimeException on failure.
 * @return mysqli
 */
function db(): mysqli
{
    static $conn = null;
    if ($conn instanceof mysqli) {
        return $conn;
    }

    $host = defined('DB_HOST') ? DB_HOST : '127.0.0.1';
    $port = (int)(defined('DB_PORT') ? DB_PORT : 3306);
    $user = defined('DB_USER') ? DB_USER : 'root';
    $pass = defined('DB_PASS') ? DB_PASS : '';
    $name = defined('DB_NAME') ? DB_NAME : '';

    $conn = @new mysqli($host, $user, $pass, $name, $port);
    if ($conn->connect_errno) {
        throw new RuntimeException('Database connection failed: ' . $conn->connect_error);
    }

    if (defined('CHARSET') && !@$conn->set_charset(CHARSET)) {
        // Fallback to utf8mb4 if provided charset fails
        @$conn->set_charset('utf8mb4');
    }

    return $conn;
}
