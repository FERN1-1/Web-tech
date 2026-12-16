<?php
// MODULE 1 - 1.3 Forgot Password (saves new password). Author: Member 1
require_once __DIR__ . '/../config.php';
require_once ROOT_PATH . '/include/auth_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('forgot_password.php'); }

$token    = $_POST['token'] ?? '';
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm_password'] ?? '';

if (!preg_match('/^[a-f0-9]{32}$/', $token)) {
    flash_set('error', 'Invalid reset link.');
    redirect('forgot_password.php');
}
if (strlen($password) < 6 || strlen($password) > 32 || $password !== $confirm) {
    flash_set('error', 'Password must be 6 to 32 characters and both passwords must match.');
    redirect('reset_password.php?token=' . urlencode($token));
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$tokenHash = hash('sha256', $token);
$stmt = $conn->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_expires = NULL
                        WHERE reset_token = ? AND reset_expires > NOW()");
$stmt->bind_param('ss', $hash, $tokenHash);
$stmt->execute();
$ok = $stmt->affected_rows === 1;
$stmt->close();

if ($ok) {
    flash_set('success', 'Password updated. You can now log in.');
    redirect('login.php');
}
flash_set('error', 'This reset link is invalid or has expired.');
redirect('forgot_password.php');
