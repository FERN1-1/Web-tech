<?php
// MODULE 1 - 1.4 Profile Management (handler). Author: Member 1
require_once __DIR__ . '/../config.php';
require_once ROOT_PATH . '/include/auth_check.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('profile.php'); }

$uid    = (int)$_SESSION['user_id'];
$action = $_POST['action'] ?? '';

if ($action === 'update_profile') {
    $name     = trim($_POST['name'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $category = $_POST['category'] ?? '';

    if ($name === '' || strlen($name) > 255 ||
        !preg_match('/^[0-9]{10,11}$/', $phone) ||
        !in_array($category, ['Staff', 'Student', 'Public'], true)) {
        flash_set('error', 'Please enter a valid name, a 10-11 digit phone number and a category.');
    } else {
        $stmt = $conn->prepare("UPDATE users SET name = ?, phone = ?, category = ? WHERE user_id = ?");
        $stmt->bind_param('sssi', $name, $phone, $category, $uid);
        if ($stmt->execute()) {
            $_SESSION['name'] = $name;
            flash_set('success', 'Profile updated successfully.');
        } else {
            flash_set('error', 'Could not update profile.');
        }
        $stmt->close();
    }

} elseif ($action === 'change_password') {
    $current = $_POST['current_password'] ?? '';
    $new     = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    $stmt = $conn->prepare("SELECT password FROM users WHERE user_id = ?");
    $stmt->bind_param('i', $uid);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$row || !password_verify($current, $row['password'])) {
        flash_set('error', 'Current password is incorrect.');
    } elseif (strlen($new) < 6 || strlen($new) > 32) {
        flash_set('error', 'New password must be 6 to 32 characters.');
    } elseif ($new !== $confirm) {
        flash_set('error', 'New passwords do not match.');
    } else {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE user_id = ?");
        $stmt->bind_param('si', $hash, $uid);
        $stmt->execute();
        $stmt->close();
        session_regenerate_id(true);
        flash_set('success', 'Password changed successfully.');
    }
}
redirect('profile.php');
