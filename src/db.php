<?php

/**
 * Database connection + small helpers.
 *
 * Configuration, in order of priority:
 *   1. Environment variables: DB_DRIVER, DB_HOST, DB_PORT, DB_NAME,
 *      DB_USER, DB_PASS, DB_SQLITE_PATH
 *   2. src/config.php  (copy src/config.example.php to src/config.php)
 *   3. Built-in defaults for a local MySQL/XAMPP setup
 *
 * MySQL is the primary setup. For a zero-setup demo you can run with
 * SQLite instead:  DB_DRIVER=sqlite php -S localhost:8000 -t public
 * (the contacts table is created automatically in SQLite mode).
 */

// Start the session immediately, before any page output, so CSRF
// tokens can be stored. (Starting it inside csrfToken() is too late:
// that is called from the HTML form, after headers are sent.)
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function dbConfig(): array
{
    $file = __DIR__ . '/config.php';
    $fromFile = is_file($file) ? (array) require $file : [];

    $get = static function (string $key, string $default) use ($fromFile): string {
        $env = getenv($key);
        if ($env !== false && $env !== '') {
            return $env;
        }
        return (string) ($fromFile[strtolower($key)] ?? $default);
    };

    return [
        'driver'      => $get('DB_DRIVER', 'mysql'),
        'host'        => $get('DB_HOST', '127.0.0.1'),
        'port'        => $get('DB_PORT', '3306'),
        'name'        => $get('DB_NAME', 'contact_manager'),
        'user'        => $get('DB_USER', 'root'),
        'pass'        => $get('DB_PASS', ''),
        'sqlite_path' => $get('DB_SQLITE_PATH', __DIR__ . '/../database.sqlite'),
    ];
}

function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $config = dbConfig();
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        if ($config['driver'] === 'sqlite') {
            $pdo = new PDO('sqlite:' . $config['sqlite_path'], null, null, $options);
            // Zero-setup demo: make sure the table exists.
            $pdo->exec(
                'CREATE TABLE IF NOT EXISTS contacts (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    name VARCHAR(100) NOT NULL,
                    email VARCHAR(150) NOT NULL UNIQUE,
                    phone VARCHAR(20) NOT NULL,
                    address VARCHAR(255) DEFAULT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )'
            );
        } else {
            $dsn = "mysql:host={$config['host']};port={$config['port']};"
                 . "dbname={$config['name']};charset=utf8mb4";
            $pdo = new PDO($dsn, $config['user'], $config['pass'], $options);
        }
    }

    return $pdo;
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function csrfToken(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf'];
}

function verifyCsrf(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        http_response_code(419);
        exit('Invalid CSRF token.');
    }
}
