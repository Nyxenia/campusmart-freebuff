<?php
declare(strict_types=1);

require_once __DIR__ . '/_bootstrap.php';

try {
    $admin = require_admin($pdo);
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

    if ($method === 'GET') {
        $query = $pdo->query(
            "SELECT id, full_name, username, email, department, year_level, bio, account_status, created_at "
            . "FROM users WHERE role = 'student' ORDER BY created_at DESC, id DESC"
        );
        $users = array_map(static fn(array $user): array => [
            'id' => (int) $user['id'],
            'fullName' => (string) $user['full_name'],
            'username' => (string) $user['username'],
            'email' => (string) $user['email'],
            'department' => (string) ($user['department'] ?? ''),
            'yearLevel' => (string) ($user['year_level'] ?? ''),
            'bio' => (string) ($user['bio'] ?? ''),
            'status' => (string) $user['account_status'],
            'createdAt' => (string) ($user['created_at'] ?? ''),
        ], $query->fetchAll());
        send_json(['users' => $users]);
    }

    if ($method !== 'POST') {
        send_json(['error' => 'Method not allowed.'], 405);
    }

    $data = request_data();
    $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
    $status = (string) ($data['status'] ?? '');
    if (!$id || !in_array($status, ['active', 'disabled'], true)) {
        send_json(['error' => 'Choose a valid account and status.'], 422);
    }

    $update = $pdo->prepare("UPDATE users SET account_status = ? WHERE id = ? AND role = 'student'");
    $update->execute([$status, $id]);
    if ($update->rowCount() === 0) {
        $exists = $pdo->prepare("SELECT id FROM users WHERE id = ? AND role = 'student'");
        $exists->execute([$id]);
        if (!$exists->fetchColumn()) {
            send_json(['error' => 'That student account was not found.'], 404);
        }
    }

    send_json(['ok' => true, 'status' => $status]);
} catch (Throwable $error) {
    error_log('CampusMart admin users API error: ' . $error->getMessage());
    send_json(['error' => 'Student accounts could not be loaded or updated. Check the database migration.'], 500);
}
