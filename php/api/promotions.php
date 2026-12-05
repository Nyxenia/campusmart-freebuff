<?php
declare(strict_types=1);

require_once __DIR__ . '/_bootstrap.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    send_json(['error' => 'Method not allowed.'], 405);
}

try {
    $query = $pdo->query(
        'SELECT title, description FROM promotions WHERE is_active = TRUE ORDER BY created_at DESC, id DESC'
    );
    send_json(['promotions' => $query->fetchAll()]);
} catch (Throwable $error) {
    error_log('CampusMart promotions API error: ' . $error->getMessage());
    send_json(['error' => 'Promotions could not be loaded. Check the promotions table.'], 500);
}
