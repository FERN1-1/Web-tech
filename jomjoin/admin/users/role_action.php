<?php
// MODULE 2 - 2.4 Assign User Role. Author: Member 1
// Role is checked against a whitelist; an admin cannot change their own role (avoids lock-out).
require_once __DIR__ . '/../../config.php';
require_once ROOT_PATH . '/include/auth_check.php';
require_role(['Admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('manage.php'); }

$id   = intval($_POST['user_id'] ?? 0);
$role = $_POST['role'] ?? '';

if (!in_array($role, ['Admin', 'Organizer', 'Participant'], true) || $id <= 0) {
    flash_set('error', 'Invalid role or user.');
    redirect('manage.php');
}
if ($id === (int)$_SESSION['user_id']) {
    flash_set('error', 'You cannot change your own role.');
    redirect('manage.php');
}

$stmt = $conn->prepare("UPDATE users SET role = ? WHERE user_id = ?");
$stmt->bind_param('si', $role, $id);
$stmt->execute();
flash_set('success', 'Role updated to ' . $role . '.');
$stmt->close();
redirect('manage.php');
