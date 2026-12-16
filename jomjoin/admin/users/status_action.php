<?php
// MODULE 2 - 2.3 Deactivate / Activate user. Author: Member 1
// POST only (a GET link could be triggered by anyone with a crafted URL).
require_once __DIR__ . '/../../config.php';
require_once ROOT_PATH . '/include/auth_check.php';
require_role(['Admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('manage.php'); }

$id = intval($_POST['user_id'] ?? 0);
if ($id <= 0 || $id === (int)$_SESSION['user_id']) {
    flash_set('error', 'You cannot change the status of your own account.');
    redirect('manage.php');
}

$stmt = $conn->prepare("UPDATE users SET status = IF(status = 'active', 'inactive', 'active') WHERE user_id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
if ($stmt->affected_rows === 1) {
    flash_set('success', 'User status updated.');
} else {
    flash_set('error', 'User not found.');
}
$stmt->close();
redirect('manage.php');
