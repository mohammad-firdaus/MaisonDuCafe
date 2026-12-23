<?php
$envFile = __DIR__ . '/.env';
$envValues = is_file($envFile) ? parse_ini_file($envFile, false, INI_SCANNER_RAW) : [];
if ($envValues === false) {
    die("Configuration error: the .env file could not be read.");
}

function env_value($name, $default, $envValues)
{
    $value = getenv($name);
    if ($value !== false) {
        return $value;
    }
    return $envValues[$name] ?? $default;
}

define('DB_HOST', env_value('DB_HOST', 'localhost', $envValues));
define('DB_PORT', (int) env_value('DB_PORT', '3306', $envValues));
define('DB_USER', env_value('DB_USER', 'root', $envValues));
define('DB_PASS', env_value('DB_PASS', '', $envValues));
define('DB_NAME', env_value('DB_NAME', 'coffee_shop_db', $envValues));
define('DB_SSL_CA', env_value('DB_SSL_CA', '', $envValues)); // only for cloud databases that need SSL
define('CURRENCY_SYMBOL', 'RM');

// Create connection
$conn = mysqli_init();
$flags = 0;
if (DB_SSL_CA !== '') {
    mysqli_ssl_set($conn, null, null, DB_SSL_CA, null, null);
    $flags = MYSQLI_CLIENT_SSL;
}

// Check connection
try {
    $connected = @mysqli_real_connect($conn, DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT, null, $flags);
} catch (mysqli_sql_exception $e) {
    $connected = false;
}
if (!$connected) {
    error_log('Database connection failed: ' . mysqli_connect_error());
    die("Connection failed. Please check the database settings.");
}

// Set charset to utf8
mysqli_set_charset($conn, "utf8");

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}