<?php
declare(strict_types=1);

require_once __DIR__ . '/_bootstrap.php';

try {
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
        send_json(['error' => 'Method not allowed.'], 405);
    }
    $query = $pdo->query('SELECT id, category_name FROM categories ORDER BY category_name');
    $categories = array_map(static fn(array $category): array => [
        'id' => (int) $category['id'],
        'name' => (string) $category['category_name'],
    ], $query->fetchAll());
    send_json(['categories' => $categories]);
} catch (Throwable $error) {
    error_log('CampusMart categories API error: ' . $error->getMessage());
    send_json(['error' => 'Categories could not be loaded.'], 500);
}
