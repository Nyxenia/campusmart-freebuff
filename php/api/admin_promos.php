<?php
declare(strict_types=1);

require_once __DIR__ . '/_bootstrap.php';

try {
    $admin = require_admin($pdo);
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

    if ($method === 'GET') {
        $query = $pdo->query(
            'SELECT id, title, description, is_active, created_at FROM promotions ORDER BY created_at DESC, id DESC'
        );
        $promotions = array_map(static fn(array $promotion): array => [
            'id' => (int) $promotion['id'],
            'title' => (string) $promotion['title'],
            'description' => (string) $promotion['description'],
            'active' => (bool) $promotion['is_active'],
            'createdAt' => (string) $promotion['created_at'],
        ], $query->fetchAll());
        send_json(['promotions' => $promotions]);
    }

    if ($method !== 'POST') {
        send_json(['error' => 'Method not allowed.'], 405);
    }

    $data = request_data();
    $action = (string) ($data['action'] ?? 'create');

    if ($action === 'create') {
        $title = trim((string) ($data['title'] ?? ''));
        $description = trim((string) ($data['description'] ?? ''));
        if ($title === '' || mb_strlen($title) > 60 || $description === '' || mb_strlen($description) > 120) {
            send_json(['error' => 'Enter a title up to 60 characters and a description up to 120 characters.'], 422);
        }
        $insert = $pdo->prepare(
            'INSERT INTO promotions (title, description, is_active, created_by) VALUES (?, ?, TRUE, ?)'
        );
        $insert->execute([$title, $description, (int) $admin['id']]);
        send_json([
            'ok' => true,
            'id' => campusmart_last_insert_id($pdo, 'promotions_id_seq'),
        ], 201);
    }

    $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
    if (!$id) {
        send_json(['error' => 'A valid promotion ID is required.'], 422);
    }

    if ($action === 'toggle') {
        $active = filter_var($data['active'] ?? null, FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE);
        if ($active === null) {
            send_json(['error' => 'Choose whether the promotion should be active.'], 422);
        }
        $activeValue = campusmart_db_driver($pdo) === 'pgsql'
            ? ($active ? 'true' : 'false')
            : ($active ? 1 : 0);
        $update = $pdo->prepare('UPDATE promotions SET is_active = ? WHERE id = ?');
        $update->execute([$activeValue, $id]);
        if ($update->rowCount() === 0) {
            $exists = $pdo->prepare('SELECT id FROM promotions WHERE id = ?');
            $exists->execute([$id]);
            if (!$exists->fetchColumn()) send_json(['error' => 'That promotion was not found.'], 404);
        }
        send_json(['ok' => true]);
    }

    if ($action === 'delete') {
        $delete = $pdo->prepare('DELETE FROM promotions WHERE id = ?');
        $delete->execute([$id]);
        if ($delete->rowCount() === 0) send_json(['error' => 'That promotion was not found.'], 404);
        send_json(['ok' => true]);
    }

    send_json(['error' => 'Unknown promotion action.'], 404);
} catch (Throwable $error) {
    error_log('CampusMart admin promotions API error: ' . $error->getMessage());
    send_json(['error' => 'Promotions could not be loaded or saved. Check the promotions table.'], 500);
}
