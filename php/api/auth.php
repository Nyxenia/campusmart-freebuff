<?php
declare(strict_types=1);

require_once __DIR__ . '/_bootstrap.php';

try {
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $action = (string) ($_GET['action'] ?? 'current');

    if ($method === 'GET' && $action === 'current') {
        $user = current_user($pdo);
        send_json(['user' => $user ? public_user($user) : null]);
    }

    if ($method !== 'POST') {
        send_json(['error' => 'Method not allowed.'], 405);
    }

    $data = request_data();

    if ($action === 'signup') {
        $fullName = trim((string) ($data['fullName'] ?? ''));
        $username = strtolower(trim((string) ($data['username'] ?? '')));
        $email = strtolower(trim((string) ($data['email'] ?? '')));
        $password = (string) ($data['password'] ?? '');

        if ($fullName === '' || mb_strlen($fullName) > 100) {
            send_json(['error' => 'Enter your name (up to 100 characters).'], 422);
        }
        if (!preg_match('/^[a-z0-9_]{3,24}$/', $username)) {
            send_json(['error' => 'Username must be 3 to 24 characters using letters, numbers, or underscores.'], 422);
        }
        if (strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            send_json(['error' => 'Enter a valid email address (up to 100 characters).'], 422);
        }
        if (strlen($password) < 8 || strlen($password) > 200) {
            send_json(['error' => 'Password must be between 8 and 200 characters.'], 422);
        }

        $insert = $pdo->prepare(
            'INSERT INTO users (full_name, username, email, password, role) '
            . 'VALUES (:full_name, :username, :email, :password, :role)'
        );
        try {
            $insert->execute([
                'full_name' => $fullName,
                'username' => $username,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'role' => 'student',
            ]);
        } catch (PDOException $error) {
            if (campusmart_is_unique_violation($error)) {
                send_json(['error' => 'That username or email is already registered.'], 409);
            }
            throw $error;
        }
        send_json(['ok' => true, 'message' => 'Account created. You can now log in.'], 201);
    }

    if ($action === 'login') {
        $username = strtolower(trim((string) ($data['username'] ?? '')));
        $password = (string) ($data['password'] ?? '');
        $query = $pdo->prepare(
            'SELECT id, full_name, username, email, password, role, department, year_level, bio, profile_photo, account_status '
            . 'FROM users WHERE username = ? LIMIT 1'
        );
        $query->execute([$username]);
        $user = $query->fetch();

        if (!$user || (string) $user['account_status'] !== 'active' || !password_verify($password, (string) $user['password'])) {
            send_json(['error' => 'Incorrect username or password.'], 401);
        }

        session_regenerate_id(true);
        $_SESSION['campusmart_user_id'] = (int) $user['id'];
        send_json(['user' => public_user($user)]);
    }

    if ($action === 'profile') {
        $user = require_user($pdo);
        $fullName = trim((string) ($data['fullName'] ?? $user['full_name']));
        $username = strtolower(trim((string) ($data['username'] ?? '')));
        $email = strtolower(trim((string) ($data['email'] ?? '')));
        $department = trim((string) ($data['department'] ?? $user['department'] ?? ''));
        $yearLevel = trim((string) ($data['yearLevel'] ?? $user['year_level'] ?? ''));
        $bio = trim((string) ($data['bio'] ?? $user['bio'] ?? ''));
        $profilePhoto = (string) ($data['profilePhoto'] ?? $user['profile_photo'] ?? '');

        if ($fullName === '' || mb_strlen($fullName) > 100) {
            send_json(['error' => 'Enter a display name up to 100 characters.'], 422);
        }
        if (!preg_match('/^[a-z0-9_]{3,24}$/', $username)) {
            send_json(['error' => 'Username must be 3 to 24 characters using letters, numbers, or underscores.'], 422);
        }
        if (strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            send_json(['error' => 'Enter a valid email address.'], 422);
        }
        if (mb_strlen($department) > 60 || mb_strlen($yearLevel) > 30 || mb_strlen($bio) > 240) {
            send_json(['error' => 'One of the profile fields is too long.'], 422);
        }
        if ($profilePhoto !== '' && (!str_starts_with($profilePhoto, 'data:image/jpeg;base64,') || strlen($profilePhoto) > 1800000)) {
            send_json(['error' => 'Choose a smaller JPG profile photo.'], 422);
        }

        try {
            $update = $pdo->prepare(
                'UPDATE users SET full_name = :full_name, username = :username, email = :email, department = :department, '
                . 'year_level = :year_level, bio = :bio, profile_photo = :profile_photo WHERE id = :id'
            );
            $update->execute([
                'full_name' => $fullName,
                'username' => $username,
                'email' => $email,
                'department' => $department,
                'year_level' => $yearLevel,
                'bio' => $bio,
                'profile_photo' => $profilePhoto,
                'id' => (int) $user['id'],
            ]);
        } catch (PDOException $error) {
            if (campusmart_is_unique_violation($error)) {
                send_json(['error' => 'That username or email is already in use.'], 409);
            }
            throw $error;
        }

        $query = $pdo->prepare(
            'SELECT id, full_name, username, email, role, department, year_level, bio, profile_photo '
            . 'FROM users WHERE id = ?'
        );
        $query->execute([(int) $user['id']]);
        send_json(['user' => public_user($query->fetch())]);
    }

    if ($action === 'logout') {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => 'Lax',
            ]);
        }
        session_destroy();
        send_json(['ok' => true]);
    }

    send_json(['error' => 'Unknown authentication action.'], 404);
} catch (Throwable $error) {
    error_log('CampusMart auth API error: ' . $error->getMessage());
    send_json(['error' => 'The account request could not be completed. Check the database setup and migration.'], 500);
}
