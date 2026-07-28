<?php
// Function to load .env variables manually
function loadEnv($path) {
    if (!file_exists($path)) {
        return false;
    }
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue; // Skip comments
        list($name, $value) = explode('=', $line, 2);
        $_ENV[trim($name)] = trim($value);
    }
    return true;
}

// 1. Try loading local .env file
$envLoaded = loadEnv(__DIR__ . '/.env');

// 2. Fetch database credentials (Fallback to environment or default if missing)
$host = $_ENV['DB_HOST'] ?? getenv('DB_HOST') ?? 'localhost';
$db_user = $_ENV['DB_USER'] ?? getenv('DB_USER') ?? 'root';
$db_pass = $_ENV['DB_PASS'] ?? getenv('DB_PASS') ?? '';
$db_name = $_ENV['DB_NAME'] ?? getenv('DB_NAME') ?? 'portfolio_db';

// 3. Establish Database Connection
$conn = mysqli_connect($host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("Database Infrastructure Connection Interrupted: " . mysqli_connect_error());
}
?>