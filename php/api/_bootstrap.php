<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
        'path' => '/',
    ]);
    session_start();
}

function send_json(array $payload, int $status = 200): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

try {
    $pdo = require dirname(__DIR__) . '/db_connect.php';
} catch (Throwable $error) {
    error_log('CampusMart database connection failed: ' . $error->getMessage());
    send_json(['error' => $error->getMessage()], 500);
}

function request_data(): array
{
    $raw = file_get_contents('php://input');
    if ($raw === false || $raw === '') {
        return [];
    }
    $data = json_decode($raw, true);
    if (!is_array($data)) {
        send_json(['error' => 'Request data must be valid JSON.'], 400);
    }
    return $data;
}

function current_user(PDO $pdo): ?array
{
    $userId = filter_var($_SESSION['campusmart_user_id'] ?? null, FILTER_VALIDATE_INT);
    if (!$userId) {
        return null;
    }

    $query = $pdo->prepare(
        'SELECT id, full_name, username, email, role, department, year_level, bio, profile_photo, account_status '
        . 'FROM users WHERE id = ? LIMIT 1'
    );
    $query->execute([$userId]);
    $user = $query->fetch();
    if (!$user || (string) $user['account_status'] !== 'active') {
        return null;
    }
    return $user;
}

function require_user(PDO $pdo): array
{
    $user = current_user($pdo);
    if (!$user) {
        send_json(['error' => 'Please log in to continue.'], 401);
    }
    return $user;
}

function require_admin(PDO $pdo): array
{
    $user = require_user($pdo);
    if ((string) $user['role'] !== 'admin') {
        send_json(['error' => 'Administrator access is required.'], 403);
    }
    return $user;
}

function campusmart_db_driver(PDO $pdo): string
{
    return (string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
}

function campusmart_last_insert_id(PDO $pdo, string $sequenceName): int
{
    $id = campusmart_db_driver($pdo) === 'pgsql'
        ? $pdo->lastInsertId($sequenceName)
        : $pdo->lastInsertId();

    return (int) $id;
}

function campusmart_is_unique_violation(PDOException $error): bool
{
    return in_array((string) $error->getCode(), ['23000', '23505'], true);
}

function campusmart_utc_datetime(PDO $pdo, ?int $timestamp = null): string
{
    $format = campusmart_db_driver($pdo) === 'pgsql'
        ? 'Y-m-d H:i:sP'
        : 'Y-m-d H:i:s';

    return gmdate($format, $timestamp ?? time());
}

function public_user(array $user): array
{
    return [
        'id' => (int) $user['id'],
        'fullName' => (string) $user['full_name'],
        'username' => (string) $user['username'],
        'email' => (string) $user['email'],
        'role' => (string) $user['role'],
        'department' => (string) ($user['department'] ?? ''),
        'yearLevel' => (string) ($user['year_level'] ?? ''),
        'bio' => (string) ($user['bio'] ?? ''),
        'profilePhoto' => (string) ($user['profile_photo'] ?? ''),
    ];
}
