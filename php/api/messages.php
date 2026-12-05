<?php
declare(strict_types=1);

require_once __DIR__ . '/_bootstrap.php';

function get_chat_conversation(PDO $pdo, int $conversationId, int $userId): ?array
{
    $query = $pdo->prepare(
        'SELECT c.id, c.product_id, c.buyer_id, c.seller_id, p.product_name, '
        . 'buyer.username AS buyer_username, seller.username AS seller_username '
        . 'FROM chat_conversations c '
        . 'INNER JOIN products p ON p.id = c.product_id '
        . 'INNER JOIN users buyer ON buyer.id = c.buyer_id '
        . 'INNER JOIN users seller ON seller.id = c.seller_id '
        . 'WHERE c.id = ? AND (c.buyer_id = ? OR c.seller_id = ?) LIMIT 1'
    );
    $query->execute([$conversationId, $userId, $userId]);
    $conversation = $query->fetch();
    return $conversation ?: null;
}

try {
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $action = trim((string) ($_GET['action'] ?? 'list'));
    $user = require_user($pdo);
    $userId = (int) $user['id'];

    if ($method === 'GET' && $action === 'list') {
        $productId = null;
        if (array_key_exists('product_id', $_GET)) {
            $productId = filter_var($_GET['product_id'], FILTER_VALIDATE_INT);
            if (!$productId) {
                send_json(['error' => 'Choose a valid listing.'], 422);
            }
            $ownerQuery = $pdo->prepare('SELECT seller_id FROM products WHERE id = ? LIMIT 1');
            $ownerQuery->execute([(int) $productId]);
            $ownerId = $ownerQuery->fetchColumn();
            if ($ownerId === false) {
                send_json(['error' => 'That listing could not be found.'], 404);
            }
            if ((int) $ownerId !== $userId) {
                send_json(['error' => 'You can only view chats for your own listings.'], 403);
            }
        }

        $conversationFilter = 'WHERE (c.buyer_id = ? OR c.seller_id = ?)';
        $queryValues = [$userId, $userId, $userId];
        if ($productId !== null) {
            $conversationFilter .= ' AND c.product_id = ?';
            $queryValues[] = (int) $productId;
        }
        $query = $pdo->prepare(
            'SELECT c.id, c.product_id, c.buyer_id, c.seller_id, c.updated_at, p.product_name, '
            . 'buyer.username AS buyer_username, seller.username AS seller_username, '
            . '(SELECT m.message_text FROM chat_messages m WHERE m.conversation_id = c.id '
            . 'ORDER BY m.id DESC LIMIT 1) AS last_message, '
            . '(SELECT m.created_at FROM chat_messages m WHERE m.conversation_id = c.id '
            . 'ORDER BY m.id DESC LIMIT 1) AS last_message_at, '
            . '(SELECT COUNT(*) FROM chat_messages unread WHERE unread.conversation_id = c.id '
            . 'AND unread.sender_id <> ? AND unread.read_at IS NULL) AS unread_count '
            . 'FROM chat_conversations c '
            . 'INNER JOIN products p ON p.id = c.product_id '
            . 'INNER JOIN users buyer ON buyer.id = c.buyer_id '
            . 'INNER JOIN users seller ON seller.id = c.seller_id '
            . $conversationFilter . ' '
            . 'ORDER BY c.updated_at DESC, c.id DESC'
        );
        $query->execute($queryValues);
        $conversations = array_map(static function (array $row) use ($userId): array {
            $isBuyer = (int) $row['buyer_id'] === $userId;
            return [
                'id' => (int) $row['id'],
                'productId' => (int) $row['product_id'],
                'productName' => (string) $row['product_name'],
                'otherUsername' => (string) ($isBuyer ? $row['seller_username'] : $row['buyer_username']),
                'lastMessage' => (string) ($row['last_message'] ?? 'Conversation started'),
                'lastMessageAt' => (string) ($row['last_message_at'] ?? $row['updated_at']),
                'unreadCount' => (int) $row['unread_count'],
            ];
        }, $query->fetchAll());
        send_json(['conversations' => $conversations]);
    }

    if ($method === 'GET' && $action === 'messages') {
        $conversationId = filter_var($_GET['conversation_id'] ?? null, FILTER_VALIDATE_INT);
        if (!$conversationId) {
            send_json(['error' => 'Choose a valid conversation.'], 422);
        }
        $conversation = get_chat_conversation($pdo, (int) $conversationId, $userId);
        if (!$conversation) {
            send_json(['error' => 'That conversation could not be found.'], 404);
        }

        $markRead = $pdo->prepare(
            'UPDATE chat_messages SET read_at = CURRENT_TIMESTAMP '
            . 'WHERE conversation_id = ? AND sender_id <> ? AND read_at IS NULL'
        );
        $markRead->execute([(int) $conversationId, $userId]);
        $query = $pdo->prepare(
            'SELECT m.id, m.sender_id, m.message_text, m.created_at, u.username '
            . 'FROM chat_messages m INNER JOIN users u ON u.id = m.sender_id '
            . 'WHERE m.conversation_id = ? ORDER BY m.id ASC'
        );
        $query->execute([(int) $conversationId]);
        $messages = array_map(static fn(array $row): array => [
            'id' => (int) $row['id'],
            'senderId' => (int) $row['sender_id'],
            'senderUsername' => (string) $row['username'],
            'text' => (string) $row['message_text'],
            'createdAt' => (string) $row['created_at'],
        ], $query->fetchAll());

        send_json([
            'conversation' => [
                'id' => (int) $conversation['id'],
                'productName' => (string) $conversation['product_name'],
                'otherUsername' => (int) $conversation['buyer_id'] === $userId
                    ? (string) $conversation['seller_username']
                    : (string) $conversation['buyer_username'],
            ],
            'messages' => $messages,
        ]);
    }

    if ($method === 'POST' && $action === 'start') {
        $data = request_data();
        $productId = filter_var($data['productId'] ?? null, FILTER_VALIDATE_INT);
        if (!$productId) {
            send_json(['error' => 'This listing is not connected to the marketplace database.'], 422);
        }

        $productQuery = $pdo->prepare(
            "SELECT id, seller_id, status FROM products WHERE id = ? AND status IN ('available', 'reserved') LIMIT 1"
        );
        $productQuery->execute([(int) $productId]);
        $product = $productQuery->fetch();
        if (!$product) {
            send_json(['error' => 'That listing is no longer available for chat.'], 404);
        }
        if ((int) $product['seller_id'] === $userId) {
            send_json(['error' => 'You cannot start a chat with yourself about your own listing.'], 422);
        }

        if (campusmart_db_driver($pdo) === 'pgsql') {
            $create = $pdo->prepare(
                'INSERT INTO chat_conversations (product_id, buyer_id, seller_id) VALUES (?, ?, ?) '
                . 'ON CONFLICT (product_id, buyer_id) DO UPDATE '
                . 'SET updated_at = chat_conversations.updated_at RETURNING id'
            );
            $create->execute([(int) $productId, $userId, (int) $product['seller_id']]);
            $conversationId = (int) $create->fetchColumn();
        } else {
            $create = $pdo->prepare(
                'INSERT INTO chat_conversations (product_id, buyer_id, seller_id) VALUES (?, ?, ?) '
                . 'ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)'
            );
            $create->execute([(int) $productId, $userId, (int) $product['seller_id']]);
            $conversationId = campusmart_last_insert_id($pdo, 'chat_conversations_id_seq');
        }
        send_json(['conversationId' => $conversationId], 201);
    }

    if ($method === 'POST' && $action === 'send') {
        $data = request_data();
        $conversationId = filter_var($data['conversationId'] ?? null, FILTER_VALIDATE_INT);
        $message = trim((string) ($data['message'] ?? ''));
        if (!$conversationId || $message === '' || mb_strlen($message) > 500) {
            send_json(['error' => 'Enter a message up to 500 characters.'], 422);
        }
        if (!get_chat_conversation($pdo, (int) $conversationId, $userId)) {
            send_json(['error' => 'That conversation could not be found.'], 404);
        }

        $insert = $pdo->prepare(
            'INSERT INTO chat_messages (conversation_id, sender_id, message_text) VALUES (?, ?, ?)'
        );
        $insert->execute([(int) $conversationId, $userId, $message]);
        $update = $pdo->prepare('UPDATE chat_conversations SET updated_at = CURRENT_TIMESTAMP WHERE id = ?');
        $update->execute([(int) $conversationId]);
        send_json([
            'ok' => true,
            'messageId' => campusmart_last_insert_id($pdo, 'chat_messages_id_seq'),
        ], 201);
    }

    send_json(['error' => 'Unknown messages action.'], 404);
} catch (Throwable $error) {
    error_log('CampusMart messages API error: ' . $error->getMessage());
    send_json(['error' => 'Messages are unavailable. Import database/chat_migration.sql and check the database connection.'], 500);
}
