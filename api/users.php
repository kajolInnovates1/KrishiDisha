<?php
require_once 'config.php';

$method = getRequestMethod();
$action = $_GET['action'] ?? '';

if ($method === 'POST') {
    $data = getJsonInput();
    if (!$data) {
        sendError(400, 'Invalid JSON input');
    }

    if ($action === 'register') {
        $name = $data['name'] ?? '';
        $email = $data['email'] ?? '';
        $password = $data['password'] ?? '';

        if (!$name || !$email || !$password) {
            sendError(400, 'name, email, and password are required');
        }

        $checkEmail = mysqli_query($GLOBALS['conn'], "SELECT id FROM users WHERE email = '" . sanitize($email) . "' LIMIT 1");
        if (mysqli_num_rows($checkEmail) > 0) {
            sendError(409, 'Email already registered');
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $result = mysqli_query($GLOBALS['conn'], "INSERT INTO users (name, email, password) VALUES ('" . sanitize($name) . "', '" . sanitize($email) . "', '$hash')");

        if ($result) {
            $userId = mysqli_insert_id($GLOBALS['conn']);
            sendResponse(201, 'User registered successfully', ['id' => $userId, 'email' => $email]);
        } else {
            sendError(500, 'Failed to register user');
        }
    } elseif ($action === 'login') {
        $email = $data['email'] ?? '';
        $password = $data['password'] ?? '';

        if (!$email || !$password) {
            sendError(400, 'email and password are required');
        }

        $result = mysqli_query($GLOBALS['conn'], "SELECT * FROM users WHERE email = '" . sanitize($email) . "' LIMIT 1");
        $user = mysqli_fetch_assoc($result);

        if (!$user || !password_verify($password, $user['password'])) {
            sendError(401, 'Invalid email or password');
        }

        sendResponse(200, 'Login successful', [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role']
        ]);
    } else {
        sendError(400, 'Invalid action');
    }
} else {
    sendError(405, 'Method not allowed');
}
