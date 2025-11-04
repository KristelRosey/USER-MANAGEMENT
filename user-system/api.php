<?php
session_start();
header('Content-Type: application/json');
require 'db.php';

$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';

function respond($success, $message, $extra = []) {
    echo json_encode(array_merge(['success' => $success, 'message' => $message], $extra));
    exit;
}

global $pdo;


if ($action === 'login') {
    $username = trim($input['username'] ?? '');
    $password = $input['password'] ?? '';

    if (!$username || !$password) {
        respond(false, 'Please fill in all fields.');
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($password, $user['password'])) {
        respond(false, 'Invalid username or password.');
    }


    $_SESSION['user'] = [
        'id' => $user['id'],
        'username' => $user['username'],
        'firstname' => $user['firstname'],
        'lastname' => $user['lastname'],
        'is_admin' => (bool)$user['is_admin'], 
    ];

    respond(true, 'Login successful.');
}


if ($action === 'register') {
    $username = trim($input['username'] ?? '');
    $firstname = trim($input['firstname'] ?? '');
    $lastname = trim($input['lastname'] ?? '');
    $password = $input['password'] ?? '';
    $confirm_password = $input['confirm_password'] ?? '';

    if (!$username || !$firstname || !$lastname || !$password || !$confirm_password) {
        respond(false, 'Please fill in all fields.');
    }
    if ($password !== $confirm_password) {
        respond(false, 'Passwords do not match.');
    }
    if (strlen($password) < 8) {
        respond(false, 'Password must be at least 8 characters.');
    }


    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        respond(false, 'Username already taken.');
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (username, firstname, lastname, password) VALUES (?, ?, ?, ?)");
    $stmt->execute([$username, $firstname, $lastname, $hashedPassword]);

    respond(true, 'Registration successful. You can now log in.');
}


if ($action === 'get_users') {
    if (!isset($_SESSION['user']) || !$_SESSION['user']['is_admin']) {
        respond(false, 'Unauthorized.');
    }

    $stmt = $pdo->query("SELECT id, username, firstname, lastname, is_admin, date_added FROM users ORDER BY id DESC");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

 
    $users = array_map(function($u) {
        $u['is_admin'] = (bool)$u['is_admin'];
        return $u;
    }, $users);

    respond(true, 'Users fetched successfully.', ['users' => $users]);
}

respond(false, 'Invalid action.');
