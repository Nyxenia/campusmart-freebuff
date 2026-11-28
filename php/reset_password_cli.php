<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

try {
    $pdo = require __DIR__ . '/db_connect.php';

    fwrite(STDOUT, 'Username to reset: ');
    $username = strtolower(trim((string) fgets(STDIN)));

    fwrite(STDOUT, 'New password (8 to 200 characters): ');
    $password = rtrim((string) fgets(STDIN), "\r\n");

    if (!preg_match('/^[a-z0-9_]{3,24}$/', $username)) {
        fwrite(STDERR, "Enter a valid username.\n");
        exit(1);
    }
    if (strlen($password) < 8 || strlen($password) > 200) {
        fwrite(STDERR, "Password must be between 8 and 200 characters.\n");
        exit(1);
    }

    $update = $pdo->prepare('UPDATE users SET password = ? WHERE username = ?');
    $update->execute([password_hash($password, PASSWORD_DEFAULT), $username]);

    if ($update->rowCount() !== 1) {
        fwrite(STDERR, "No user was updated. Check the username and try again.\n");
        exit(1);
    }

    fwrite(STDOUT, "Password reset successfully.\n");
} catch (Throwable $error) {
    fwrite(STDERR, 'Password reset failed: ' . $error->getMessage() . "\n");
    exit(1);
}
