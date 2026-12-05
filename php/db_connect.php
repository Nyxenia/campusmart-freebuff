<?php
declare(strict_types=1);

$config = [
    'host' => getenv('CAMPUSMART_DB_HOST') ?: '127.0.0.1',
    'database' => getenv('CAMPUSMART_DB_NAME') ?: 'campusmart_db',
    'username' => getenv('CAMPUSMART_DB_USER') ?: 'root',
    'password' => getenv('CAMPUSMART_DB_PASSWORD') ?: '',
];

$localConfig = __DIR__ . '/config.local.php';
if (is_file($localConfig)) {
    $overrides = require $localConfig;
    if (is_array($overrides)) {
        $config = array_merge($config, $overrides);
    }
}

$driver = strtolower(trim((string) (getenv('CAMPUSMART_DB_DRIVER') ?: ($config['driver'] ?? 'mysql'))));
if ($driver === 'pgsql') {
    return require __DIR__ . '/supabase_db_connect.php';
}
if ($driver !== 'mysql') {
    throw new RuntimeException('Unsupported CampusMart database driver.');
}

$dsn = sprintf(
    'mysql:host=%s;dbname=%s;charset=utf8mb4',
    $config['host'],
    $config['database']
);

try {
    $pdo = new PDO($dsn, $config['username'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $error) {
    error_log('CampusMart database connection failed: ' . $error->getMessage());
    throw new RuntimeException(
        'CampusMart could not connect to MySQL. Check php/config.local.php.',
        0,
        $error
    );
}

return $pdo;
