<?php
declare(strict_types=1);

$configFile = getenv('CAMPUSMART_SUPABASE_DB_CONFIG')
    ?: 'D:/xampp/CampusMart_Private/supabase_db_config.php';

if (!is_file($configFile)) {
    throw new RuntimeException('Supabase database configuration file not found.');
}

$config = require $configFile;
if (!is_array($config)) {
    throw new RuntimeException('Invalid Supabase database configuration.');
}

$host = trim((string) ($config['host'] ?? ''));
$port = filter_var($config['port'] ?? null, FILTER_VALIDATE_INT);
$database = trim((string) ($config['database'] ?? ''));
$username = trim((string) ($config['username'] ?? ''));
$passwordFile = trim((string) ($config['password_file'] ?? ''));
if ($passwordFile === '' || !is_file($passwordFile)) {
    throw new RuntimeException('Supabase database password file not found.');
}

$passwordContents = file_get_contents($passwordFile);
if ($passwordContents === false) {
    throw new RuntimeException('Supabase database password file could not be read.');
}
$password = rtrim($passwordContents, "\r\n");

if (
    !preg_match('/^[A-Za-z0-9.-]+$/', $host)
    || $port === false
    || $port < 1
    || $port > 65535
    || !preg_match('/^[A-Za-z0-9_]+$/', $database)
    || !preg_match('/^[A-Za-z0-9_.-]+$/', $username)
) {
    throw new RuntimeException('Supabase database settings are incomplete or invalid.');
}

if ($password === '' || $password === 'PASTE_NEW_DATABASE_PASSWORD_HERE') {
    throw new RuntimeException('Add the new Supabase database password to the private password file.');
}

$dsn = sprintf(
    'pgsql:host=%s;port=%d;dbname=%s;sslmode=require',
    $host,
    $port,
    $database
);

try {
    return new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $error) {
    error_log('Supabase PostgreSQL connection failed: ' . $error->getMessage());
    throw new RuntimeException(
        'Could not connect to Supabase PostgreSQL. Check the private database configuration and network.',
        0,
        $error
    );
}
