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
            . 'reporter.username AS reporter_username, p.product_name, seller.username AS seller_username '
            . 'FROM safety_reports r '
            . 'INNER JOIN users reporter ON reporter.id = r.reporter_id '
            . 'LEFT JOIN products p ON p.id = r.product_id '
            . 'LEFT JOIN users seller ON seller.id = p.seller_id '
            . "WHERE r.status = 'open' ORDER BY r.created_at DESC, r.id DESC"
        );
        $reports = array_map(static fn(array $report): array => [
            'id' => (int) $report['id'],
            'productId' => $report['product_id'] === null ? null : (int) $report['product_id'],
            'reporter' => (string) $report['reporter_username'],
            'target' => (string) ($report['product_name'] ?? 'Removed listing'),
            'sellerUsername' => (string) ($report['seller_username'] ?? ''),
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
    if ($action === '') {
        $action = (string) ($data['action'] ?? '');
    }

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

    if ($action === 'remove') {
        $admin = require_admin($pdo);
        $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id) {
            send_json(['error' => 'A valid report ID is required.'], 422);
        }

        $pdo->beginTransaction();
        try {
            $reportQuery = $pdo->prepare(
                "SELECT product_id FROM safety_reports WHERE id = ? AND status = 'open' FOR UPDATE"
            );
            $reportQuery->execute([$id]);
            $report = $reportQuery->fetch();
            if (!$report) {
                $pdo->rollBack();
                send_json(['error' => 'That open report was not found.'], 404);
            }
            if ($report['product_id'] === null) {
                $pdo->rollBack();
                send_json(['error' => 'That listing has already been removed. Refresh the reports.'], 409);
            }

            $delete = $pdo->prepare('DELETE FROM products WHERE id = ?');
            $delete->execute([(int) $report['product_id']]);
            if ($delete->rowCount() === 0) {
                $pdo->rollBack();
                send_json(['error' => 'That listing no longer exists. Refresh the reports.'], 409);
            }

            $resolve = $pdo->prepare(
                "UPDATE safety_reports SET status = 'resolved', resolved_by = ?, resolved_at = ? "
                . "WHERE id = ? AND status = 'open'"
            );
            $resolve->execute([
                (int) $admin['id'],
                campusmart_utc_datetime($pdo),
                $id,
            ]);
            if ($resolve->rowCount() !== 1) {
                throw new RuntimeException('The report could not be resolved after listing removal.');
            }
            $pdo->commit();
        } catch (Throwable $error) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $error;
        }

        send_json(['ok' => true, 'status' => 'resolved']);
    }

    if ($action === 'resolve') {
        $admin = require_admin($pdo);
        $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
        $status = (string) ($data['status'] ?? 'resolved');
        if (!$id || !in_array($status, ['resolved', 'dismissed'], true)) {
            send_json(['error' => 'Choose a valid report and resolution.'], 422);
        }
        $update = $pdo->prepare(
            "UPDATE safety_reports SET status = ?, resolved_by = ?, resolved_at = ? WHERE id = ? AND status = 'open'"
        );
        $update->execute([
            $status,
            (int) $admin['id'],
            campusmart_utc_datetime($pdo),
            $id,
        ]);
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
