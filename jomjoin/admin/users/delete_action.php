<?php
// MODULE 2 - 2.3 Delete user. Author: Member 1
require_once __DIR__ . '/../../config.php';
require_once ROOT_PATH . '/include/auth_check.php';
require_role(['Admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('manage.php'); }

$id = intval($_POST['user_id'] ?? 0);
if ($id <= 0 || $id === (int)$_SESSION['user_id']) {
    flash_set('error', 'You cannot delete your own account.');
    redirect('manage.php');
}

$stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
$stmt->bind_param('i', $id);
if ($stmt->execute()) {
    flash_set($stmt->affected_rows === 1 ? 'success' : 'error',
              $stmt->affected_rows === 1 ? 'User deleted.' : 'User not found.');
} else {
    // e.g. foreign key from registrations/feedback tables
    flash_set('error', 'This user has related records and cannot be deleted. Deactivate the account instead.');
}
$stmt->close();
redirect('manage.php');
