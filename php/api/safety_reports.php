<?php
declare(strict_types=1);

require_once __DIR__ . '/_bootstrap.php';

try {
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $action = (string) ($_GET['action'] ?? '');

    if ($method === 'GET') {
        require_admin($pdo);
        $query = $pdo->query(
            "SELECT r.id, r.reporter_id, r.product_id, r.reason, r.details, r.status, r.created_at, "
            . 'reporter.username AS reporter_username, p.product_name '
            . 'FROM safety_reports r '
            . 'INNER JOIN users reporter ON reporter.id = r.reporter_id '
            . 'LEFT JOIN products p ON p.id = r.product_id '
            . "WHERE r.status = 'open' ORDER BY r.created_at DESC, r.id DESC"
        );
        $reports = array_map(static fn(array $report): array => [
            'id' => (int) $report['id'],
            'reporter' => (string) $report['reporter_username'],
            'target' => (string) ($report['product_name'] ?? 'Removed listing'),
            'reason' => (string) $report['reason'],
            'details' => (string) $report['details'],
            'createdAt' => (string) $report['created_at'],
        ], $query->fetchAll());
        send_json(['reports' => $reports]);
    }

    if ($method !== 'POST') {
        send_json(['error' => 'Method not allowed.'], 405);
    }
    $data = request_data();

    if ($action === 'submit') {
        $user = require_user($pdo);
        $productId = filter_var($data['productId'] ?? null, FILTER_VALIDATE_INT);
        $reason = trim((string) ($data['reason'] ?? ''));
        $details = trim((string) ($data['details'] ?? ''));
        $allowedReasons = ['Misleading information', 'Prohibited item', 'Suspected scam', 'Harassment or safety concern', 'Other'];
        if (!$productId || !in_array($reason, $allowedReasons, true) || $details === '' || mb_strlen($details) > 1000) {
            send_json(['error' => 'Choose a reason and enter details (up to 1,000 characters).'], 422);
        }
        $product = $pdo->prepare('SELECT id, seller_id FROM products WHERE id = ?');
        $product->execute([$productId]);
        $row = $product->fetch();
        if (!$row) send_json(['error' => 'That listing could not be found.'], 404);
        if ((int) $row['seller_id'] === (int) $user['id']) {
            send_json(['error' => 'You cannot report your own listing.'], 422);
        }
        $insert = $pdo->prepare(
            'INSERT INTO safety_reports (reporter_id, product_id, reason, details) VALUES (?, ?, ?, ?)'
        );
        $insert->execute([(int) $user['id'], $productId, $reason, $details]);
        send_json(['ok' => true], 201);
    }

    if ($action === 'resolve') {
        $admin = require_admin($pdo);
        $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
        $status = (string) ($data['status'] ?? 'resolved');
        if (!$id || !in_array($status, ['resolved', 'dismissed'], true)) {
            send_json(['error' => 'Choose a valid report and resolution.'], 422);
        }
        $update = $pdo->prepare(
            "UPDATE safety_reports SET status = ?, resolved_by = ?, resolved_at = UTC_TIMESTAMP() WHERE id = ? AND status = 'open'"
        );
        $update->execute([$status, (int) $admin['id'], $id]);
        if ($update->rowCount() === 0) {
            $exists = $pdo->prepare('SELECT id FROM safety_reports WHERE id = ?');
            $exists->execute([$id]);
            if (!$exists->fetchColumn()) send_json(['error' => 'That report was not found.'], 404);
        }
        send_json(['ok' => true]);
    }

    send_json(['error' => 'Unknown safety report action.'], 404);
} catch (Throwable $error) {
    error_log('CampusMart safety reports API error: ' . $error->getMessage());
    send_json(['error' => 'Safety reports could not be loaded or saved. Check the safety reports table.'], 500);
}
