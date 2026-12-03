<?php
declare(strict_types=1);

require __DIR__ . '/config.php';
start_app_session();

$action = $_GET['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($action === 'me' && $method === 'GET') {
    json_response(200, ['user' => $_SESSION['user'] ?? null]);
}

if (!in_array($method, ['POST'], true)) {
    header('Allow: GET, POST');
    json_response(405, ['error' => 'This action is not available.']);
}

$data = read_json_body();

if ($action === 'logout') {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $cookie = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $cookie['path'],
            'domain' => $cookie['domain'],
            'secure' => $cookie['secure'],
            'httponly' => $cookie['httponly'],
            'samesite' => $cookie['samesite'] ?? 'Lax',
        ]);
    }
    session_destroy();
    json_response(200, ['ok' => true]);
}

if ($action === 'signup') {
    $name = $data['name'] ?? null;
    $email = $data['email'] ?? null;
    $password = $data['password'] ?? null;
    if (!is_string($name) || !is_string($email) || !is_string($password)) {
        json_response(400, ['error' => 'Please check your details and try again.']);
    }

    $name = trim($name);
    $email = strtolower(trim($email));
    if (text_length($name) < 2 || text_length($name) > 60) {
        json_response(400, ['error' => 'Your name must be 2 to 60 characters.']);
    }
    if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        json_response(400, ['error' => 'Enter a valid email address.']);
    }
    if (strlen($password) < 8 || strlen($password) > 128) {
        json_response(400, ['error' => 'Your password must be 8 to 128 characters.']);
    }

    try {
        $statement = database()->prepare(
            'INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :password_hash)'
        );
        $statement->execute([
            'name' => $name,
            'email' => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        ]);
        $user = ['id' => (int) database()->lastInsertId(), 'name' => $name, 'email' => $email];
    } catch (PDOException $error) {
        if ($error->getCode() === '23000') {
            json_response(409, ['error' => 'An account with that email already exists.']);
        }
        error_log('Chakula signup database error: ' . $error->getMessage());
        json_response(503, ['error' => 'The local database is not ready. Check the setup instructions and try again.']);
    }

    session_regenerate_id(true);
    $_SESSION['user'] = $user;
    json_response(201, ['user' => $user]);
}

if ($action === 'login') {
    $email = $data['email'] ?? null;
    $password = $data['password'] ?? null;
    if (!is_string($email) || !is_string($password) || strlen($password) > 128) {
        json_response(400, ['error' => 'Enter your email and password.']);
    }

    try {
        $statement = database()->prepare(
            'SELECT id, name, email, password_hash FROM users WHERE email = :email LIMIT 1'
        );
        $statement->execute(['email' => strtolower(trim($email))]);
        $account = $statement->fetch();
    } catch (PDOException $error) {
        error_log('Chakula login database error: ' . $error->getMessage());
        json_response(503, ['error' => 'The local database is not ready. Check the setup instructions and try again.']);
    }

    if (!$account || !password_verify($password, $account['password_hash'])) {
        json_response(401, ['error' => 'Email or password is not correct.']);
    }

    session_regenerate_id(true);
    $_SESSION['user'] = public_user($account);
    json_response(200, ['user' => $_SESSION['user']]);
}

json_response(404, ['error' => 'Page not found.']);
