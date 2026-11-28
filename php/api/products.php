<?php
declare(strict_types=1);

require_once __DIR__ . '/_bootstrap.php';

function product_payload(array $row): array
{
    $description = trim((string) ($row['description'] ?? ''));
    return [
        'id' => (string) $row['id'],
        'name' => (string) $row['product_name'],
        'category' => (string) $row['category_name'],
        'categoryId' => (int) $row['category_id'],
        'tag' => (string) ($row['tag'] ?? ''),
        'condition' => (string) ($row['item_condition'] ?? ''),
        'price' => (float) $row['price'],
        'priceNote' => (string) ($row['price_type'] ?? 'Fixed Price'),
        'image' => (string) ($row['image'] ?? ''),
        'imageAlt' => (string) $row['product_name'],
        'description' => $description === '' ? [] : preg_split('/\R+/', $description),
        'date' => !empty($row['created_at']) ? date('M j, Y', strtotime((string) $row['created_at'])) : '',
        'seller' => '@' . (string) $row['username'],
        'sellerUsername' => (string) $row['username'],
        'sellerName' => (string) $row['full_name'],
        'rating' => 'New',
        'trades' => '0',
        'status' => (string) $row['status'],
    ];
}

try {
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

    if ($method === 'GET') {
        $scope = (string) ($_GET['scope'] ?? 'catalog');
        $sql = 'SELECT p.id, p.seller_id, p.category_id, p.product_name, p.description, p.price, '
            . 'p.item_condition, p.status, p.tag, p.price_type, p.image, p.created_at, '
            . 'c.category_name, u.username, u.full_name '
            . 'FROM products p INNER JOIN categories c ON c.id = p.category_id '
            . 'INNER JOIN users u ON u.id = p.seller_id ';

        if ($scope === 'admin') {
            require_admin($pdo);
            $query = $pdo->query($sql . 'ORDER BY p.created_at DESC, p.id DESC');
        } elseif ($scope === 'mine') {
            $user = require_user($pdo);
            $query = $pdo->prepare($sql . 'WHERE p.seller_id = ? ORDER BY p.created_at DESC, p.id DESC');
            $query->execute([(int) $user['id']]);
        } else {
            $query = $pdo->query($sql . "WHERE p.status = 'available' ORDER BY p.created_at DESC, p.id DESC");
        }
        send_json(['products' => array_map('product_payload', $query->fetchAll())]);
    }

    if ($method === 'POST' && (string) ($_GET['action'] ?? '') === 'moderate') {
        require_admin($pdo);
        $data = request_data();
        $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
        $status = (string) ($data['status'] ?? '');
        if (!$id || !in_array($status, ['available', 'rejected'], true)) {
            send_json(['error' => 'Choose a valid listing and moderation status.'], 422);
        }

        $update = $pdo->prepare("UPDATE products SET status = ? WHERE id = ? AND status = 'pending'");
        $update->execute([$status, $id]);
        if ($update->rowCount() === 0) {
            $exists = $pdo->prepare('SELECT status FROM products WHERE id = ?');
            $exists->execute([$id]);
            if ($exists->fetchColumn() === false) {
                send_json(['error' => 'That listing no longer exists.'], 404);
            }
            send_json(['error' => 'That listing is no longer pending review. Refresh the list.'], 409);
        }
        send_json(['ok' => true]);
    }

    $user = require_user($pdo);
    if ($method === 'DELETE') {
        $data = request_data();
        $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id) {
            send_json(['error' => 'A valid product ID is required.'], 422);
        }
        $delete = $pdo->prepare('DELETE FROM products WHERE id = ? AND seller_id = ?');
        $delete->execute([$id, (int) $user['id']]);
        if ($delete->rowCount() === 0) {
            send_json(['error' => 'That product was not found in your listings.'], 404);
        }
        send_json(['ok' => true]);
    }

    if ($method !== 'POST') {
        send_json(['error' => 'Method not allowed.'], 405);
    }

    $data = request_data();
    $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
    $title = trim((string) ($data['title'] ?? ''));
    $category = trim((string) ($data['category'] ?? ''));
    $tag = trim((string) ($data['tag'] ?? ''));
    $condition = trim((string) ($data['condition'] ?? ''));
    $description = trim((string) ($data['description'] ?? ''));
    $price = filter_var($data['price'] ?? null, FILTER_VALIDATE_FLOAT);
    $priceType = trim((string) ($data['priceType'] ?? 'Fixed Price'));
    $status = (string) ($data['status'] ?? 'pending');
    $image = (string) ($data['image'] ?? '');

    if ($title === '' || mb_strlen($title) > 150) {
        send_json(['error' => 'Enter a product name up to 150 characters.'], 422);
    }
    if ($category === '' || mb_strlen($tag) > 40 || mb_strlen($condition) > 50 || mb_strlen($description) > 6000) {
        send_json(['error' => 'Check the category, tag, condition, and description fields.'], 422);
    }
    if ($price === false || $price <= 0 || $price > 99999999.99) {
        send_json(['error' => 'Enter a valid price greater than zero.'], 422);
    }
    if ($status === 'active') {
        $status = 'available';
    }
    if (!in_array($status, ['draft', 'pending', 'available', 'reserved', 'sold', 'rejected'], true)) {
        send_json(['error' => 'Invalid product status.'], 422);
    }
    if ($image !== '' && (!preg_match('/^data:image\/(jpeg|png|webp);base64,/', $image) || strlen($image) > 5000000)) {
        send_json(['error' => 'The product photo must be a supported image under 5 MB.'], 422);
    }

    $categoryQuery = $pdo->prepare('SELECT id FROM categories WHERE category_name = ? LIMIT 1');
    $categoryQuery->execute([$category]);
    $categoryId = $categoryQuery->fetchColumn();
    if (!$categoryId) {
        send_json(['error' => 'Choose a category from the list.'], 422);
    }

    $values = [
        'seller_id' => (int) $user['id'],
        'category_id' => (int) $categoryId,
        'product_name' => $title,
        'description' => $description,
        'price' => $price,
        'item_condition' => $condition,
        'status' => $status,
        'tag' => $tag,
        'price_type' => $priceType,
        'image' => $image,
    ];

    if ($id) {
        $exists = $pdo->prepare('SELECT id FROM products WHERE id = ? AND seller_id = ?');
        $exists->execute([$id, (int) $user['id']]);
        if (!$exists->fetchColumn()) {
            send_json(['error' => 'That product was not found in your listings.'], 404);
        }
        $values['id'] = $id;
        $save = $pdo->prepare(
            'UPDATE products SET category_id = :category_id, product_name = :product_name, '
            . 'description = :description, price = :price, item_condition = :item_condition, '
            . 'status = :status, tag = :tag, price_type = :price_type, image = :image '
            . 'WHERE id = :id AND seller_id = :seller_id'
        );
        $save->execute($values);
    } else {
        $save = $pdo->prepare(
            'INSERT INTO products (seller_id, category_id, product_name, description, price, '
            . 'item_condition, status, tag, price_type, image) '
            . 'VALUES (:seller_id, :category_id, :product_name, :description, :price, '
            . ':item_condition, :status, :tag, :price_type, :image)'
        );
        $save->execute($values);
        $id = (int) $pdo->lastInsertId();
    }

    $select = $pdo->prepare(
        'SELECT p.id, p.seller_id, p.category_id, p.product_name, p.description, p.price, '
        . 'p.item_condition, p.status, p.tag, p.price_type, p.image, p.created_at, '
        . 'c.category_name, u.username, u.full_name '
        . 'FROM products p INNER JOIN categories c ON c.id = p.category_id '
        . 'INNER JOIN users u ON u.id = p.seller_id WHERE p.id = ?'
    );
    $select->execute([$id]);
    send_json(['product' => product_payload($select->fetch())]);
} catch (Throwable $error) {
    error_log('CampusMart products API error: ' . $error->getMessage());
    send_json(['error' => 'Products could not be loaded or saved. Check the database migration.'], 500);
}
