<?php
declare(strict_types=1);

// Shared hosts often do not expose environment variables. In that case, copy
// config/database.example.php to config/database.local.php and fill it in.
$localConfig = __DIR__ . '/../config/database.local.php';
$config = is_file($localConfig) ? require $localConfig : [];

$dbHost = getenv('DB_HOST') ?: ($config['host'] ?? '127.0.0.1');
$dbPort = (int) (getenv('DB_PORT') ?: ($config['port'] ?? 3306));
$dbName = getenv('DB_NAME') ?: ($config['name'] ?? 'marks');
$dbUser = getenv('DB_USER') ?: ($config['user'] ?? 'root');
$dbPassword = getenv('DB_PASSWORD');
$dbPassword = $dbPassword !== false ? $dbPassword : ($config['password'] ?? '');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($dbHost, $dbUser, $dbPassword, $dbName, $dbPort);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $exception) {
    error_log('Database connection failed: ' . $exception->getMessage());
    http_response_code(503);
    exit('The application is temporarily unable to connect to its database.');
}
