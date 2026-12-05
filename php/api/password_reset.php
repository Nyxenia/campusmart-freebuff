<?php
declare(strict_types=1);

require_once __DIR__ . '/_bootstrap.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    send_json(['error' => 'Method not allowed.'], 405);
}

$action = (string) ($_GET['action'] ?? '');
$data = request_data();

function campusmart_send_reset_email(string $recipient, string $code, array $config): bool
{
    $projectRoot = dirname(__DIR__, 2);
    $autoload = $projectRoot . '/vendor/autoload.php';
    if (is_file($autoload)) {
        require_once $autoload;
    } else {
        $mailerSource = dirname(__DIR__) . '/lib/PHPMailer/src';
        foreach (['Exception.php', 'PHPMailer.php', 'SMTP.php'] as $file) {
            $path = $mailerSource . '/' . $file;
            if (!is_file($path)) {
                error_log('CampusMart password reset email failed: PHPMailer is missing.');
                return false;
            }
            require_once $path;
        }
    }

    if (!class_exists(\PHPMailer\PHPMailer\PHPMailer::class)) {
        error_log('CampusMart password reset email failed: PHPMailer could not be loaded.');
        return false;
    }

    $username = trim((string) ($config['smtp_username'] ?? ''));
    $password = trim((string) ($config['smtp_password'] ?? ''));
    $from = trim((string) ($config['mail_from'] ?? $username));
    if ($username === '' || $password === '' || $from === '') {
        error_log('CampusMart password reset email failed: Gmail SMTP settings are missing.');
        return false;
    }

    try {
        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = $username;
        $mail->Password = $password;
        $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        $mail->Timeout = 20;
        $mail->CharSet = 'UTF-8';
        $mail->setFrom($from, 'CampusMart');
        $mail->addAddress($recipient);
        $mail->isHTML(false);
        $mail->Subject = 'Your CampusMart password reset code';
        $mail->Body = "We received a request to reset your CampusMart password.\n\n"
            . "Your 6-digit reset code is: $code\n\n"
            . "Enter this code on the Forgot Password page within 15 minutes. You can use it up to 5 times.\n\n"
            . "If you did not request this, you can ignore this email.";
        $mail->send();
        return true;
    } catch (Throwable $error) {
        error_log('CampusMart password reset SMTP error: ' . $error->getMessage());
        return false;
    }
}

try {
    if ($action === 'request') {
        $email = strtolower(trim((string) ($data['email'] ?? '')));
        if (strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            send_json(['error' => 'Enter a valid email address.'], 422);
        }

        // Always return the same response so callers cannot discover registered email addresses.
        $genericResponse = ['ok' => true, 'message' => 'If an account uses that email, a reset code will be sent shortly.'];
        $query = $pdo->prepare('SELECT id, email FROM users WHERE email = ? LIMIT 1');
        $query->execute([$email]);
        $user = $query->fetch();
        if ($user) {
            $now = time();
            $recent = $pdo->prepare(
                'SELECT id FROM password_reset_tokens WHERE user_id = ? '
                . 'AND created_at >= ? ORDER BY id DESC LIMIT 1'
            );
            $recent->execute([
                (int) $user['id'],
                campusmart_utc_datetime($pdo, $now - 60),
            ]);
            if ($recent->fetchColumn()) {
                send_json($genericResponse);
            }

            $code = (string) random_int(100000, 999999);
            $codeHash = password_hash($code, PASSWORD_BCRYPT);
            $pdo->beginTransaction();
            $pdo->prepare('DELETE FROM password_reset_tokens WHERE user_id = ?')->execute([(int) $user['id']]);
            $insert = $pdo->prepare(
                'INSERT INTO password_reset_tokens (user_id, token_hash, attempts, expires_at) VALUES (?, ?, 0, ?)'
            );
            $insert->execute([
                (int) $user['id'],
                $codeHash,
                campusmart_utc_datetime($pdo, $now + 15 * 60),
            ]);
            $pdo->commit();

            $config = is_file(dirname(__DIR__) . '/config.local.php') ? require dirname(__DIR__) . '/config.local.php' : [];
            if (!campusmart_send_reset_email((string) $user['email'], $code, $config)) {
                // Remove the unusable token; do not reveal account existence in the API response.
                $pdo->prepare('DELETE FROM password_reset_tokens WHERE user_id = ?')->execute([(int) $user['id']]);
            }
        }
        send_json($genericResponse);
    }

    if ($action === 'reset-code') {
        $email = strtolower(trim((string) ($data['email'] ?? '')));
        $code = trim((string) ($data['code'] ?? ''));
        $password = (string) ($data['password'] ?? '');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/^\d{6}$/', $code)) {
            send_json(['error' => 'The code is incorrect or expired. Request a new code.'], 400);
        }
        if (strlen($password) < 8 || strlen($password) > 200) {
            send_json(['error' => 'Password must be between 8 and 200 characters.'], 422);
        }

        $pdo->beginTransaction();
        $query = $pdo->prepare(
            'SELECT pr.id, pr.user_id, pr.token_hash, pr.attempts FROM password_reset_tokens pr '
            . 'INNER JOIN users u ON u.id = pr.user_id '
            . 'WHERE u.email = ? AND pr.expires_at > ? ORDER BY pr.id DESC LIMIT 1 FOR UPDATE'
        );
        $query->execute([$email, campusmart_utc_datetime($pdo)]);
        $reset = $query->fetch();
        if (!$reset || (int) $reset['attempts'] >= 5) {
            $pdo->rollBack();
            send_json(['error' => 'The code is incorrect or expired. Request a new code.'], 400);
        }

        if (!password_verify($code, (string) $reset['token_hash'])) {
            $attempts = (int) $reset['attempts'] + 1;
            if ($attempts >= 5) {
                $pdo->prepare('DELETE FROM password_reset_tokens WHERE id = ?')->execute([(int) $reset['id']]);
            } else {
                $pdo->prepare('UPDATE password_reset_tokens SET attempts = ? WHERE id = ?')->execute([
                    $attempts, (int) $reset['id'],
                ]);
            }
            $pdo->commit();
            send_json(['error' => 'The code is incorrect or expired. Request a new code.'], 400);
        }

        $pdo->prepare('UPDATE users SET password = ? WHERE id = ?')->execute([
            password_hash($password, PASSWORD_DEFAULT), (int) $reset['user_id'],
        ]);
        $pdo->prepare('DELETE FROM password_reset_tokens WHERE user_id = ?')->execute([(int) $reset['user_id']]);
        $pdo->commit();
        send_json(['ok' => true]);
    }

    if ($action === 'reset') {
        $token = (string) ($data['token'] ?? '');
        $password = (string) ($data['password'] ?? '');
        if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
            send_json(['error' => 'This reset link is invalid or expired. Request a new one.'], 400);
        }
        if (strlen($password) < 8 || strlen($password) > 200) {
            send_json(['error' => 'Password must be between 8 and 200 characters.'], 422);
        }
        $tokenHash = hash('sha256', $token);
        $pdo->beginTransaction();
        $query = $pdo->prepare(
            'SELECT user_id FROM password_reset_tokens WHERE token_hash = ? AND expires_at > ? LIMIT 1 FOR UPDATE'
        );
        $query->execute([$tokenHash, campusmart_utc_datetime($pdo)]);
        $reset = $query->fetch();
        if (!$reset) {
            $pdo->rollBack();
            send_json(['error' => 'This reset link is invalid or expired. Request a new one.'], 400);
        }
        $pdo->prepare('UPDATE users SET password = ? WHERE id = ?')->execute([
            password_hash($password, PASSWORD_DEFAULT), (int) $reset['user_id'],
        ]);
        $pdo->prepare('DELETE FROM password_reset_tokens WHERE user_id = ?')->execute([(int) $reset['user_id']]);
        $pdo->commit();
        send_json(['ok' => true]);
    }

    send_json(['error' => 'Unknown password reset action.'], 404);
} catch (Throwable $error) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    error_log('CampusMart password reset error: ' . $error->getMessage());
    send_json(['error' => 'Password reset is temporarily unavailable. Check the database and mail configuration.'], 500);
}
