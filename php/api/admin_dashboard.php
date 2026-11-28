<?php
declare(strict_types=1);

require_once __DIR__ . '/_bootstrap.php';

try {
    require_admin($pdo);

    $counts = [
        'students' => (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn(),
        'activeItems' => (int) $pdo->query("SELECT COUNT(*) FROM products WHERE status = 'available'")->fetchColumn(),
        'pendingListings' => (int) $pdo->query("SELECT COUNT(*) FROM products WHERE status = 'pending'")->fetchColumn(),
        'openReports' => (int) $pdo->query("SELECT COUNT(*) FROM safety_reports WHERE status = 'open'")->fetchColumn(),
    ];

    $pendingQuery = $pdo->query(
        "SELECT p.id, p.product_name, p.price, u.username "
        . "FROM products p INNER JOIN users u ON u.id = p.seller_id "
        . "WHERE p.status = 'pending' ORDER BY p.created_at DESC, p.id DESC LIMIT 5"
    );
    $pendingListings = array_map(static fn(array $item): array => [
        'id' => (int) $item['id'],
        'name' => (string) $item['product_name'],
        'price' => (float) $item['price'],
        'seller' => (string) $item['username'],
    ], $pendingQuery->fetchAll());

    $studentsQuery = $pdo->query(
        "SELECT username, email, department, account_status "
        . "FROM users WHERE role = 'student' ORDER BY created_at DESC, id DESC LIMIT 5"
    );
    $recentStudents = array_map(static fn(array $user): array => [
        'username' => (string) $user['username'],
        'email' => (string) $user['email'],
        'department' => (string) ($user['department'] ?? ''),
        'status' => (string) $user['account_status'],
    ], $studentsQuery->fetchAll());

    send_json([
        'counts' => $counts,
        'pendingListings' => $pendingListings,
        'recentStudents' => $recentStudents,
    ]);
} catch (Throwable $error) {
    error_log('CampusMart admin dashboard API error: ' . $error->getMessage());
    send_json(['error' => 'Dashboard data could not be loaded. Check the admin database migrations.'], 500);
}
