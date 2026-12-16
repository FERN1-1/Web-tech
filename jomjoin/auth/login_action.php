<?php
// MODULE 1 - 1.2 Login (handler). Author: Member 1
// Security: prepared statement, password_verify, session_regenerate_id (session fixation),
// browser fingerprint (session hijacking), same error message for wrong email/password.
require_once __DIR__ . '/../config.php';
require_once ROOT_PATH . '/include/auth_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('login.php'); }

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$stmt = $conn->prepare("SELECT user_id, name, password, role, status FROM users WHERE email = ?");
$stmt->bind_param('s', $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($user && password_verify($password, $user['password'])) {
    if ($user['status'] !== 'active') {
        flash_set('error', 'Your account has been deactivated. Please contact the administrator.');
        redirect('login.php');
    }
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$user['user_id'];
    $_SESSION['name']    = $user['name'];
    $_SESSION['role']    = $user['role'];
    $_SESSION['fp']      = hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '');

    flash_set('success', 'Welcome back, ' . $user['name'] . '!');
    redirect($user['role'] === 'Admin' ? BASE_PATH_ADMIN . 'index.php' : BASE_URL . '/index.php');
}

flash_set('error', 'Invalid email or password.');
redirect('login.php');
