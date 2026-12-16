<?php
// MODULE 2 - 2.2 Edit User Information (handler). Author: Member 1
require_once __DIR__ . '/../../config.php';
require_once ROOT_PATH . '/include/auth_check.php';
require_role(['Admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('manage.php'); }

$id       = intval($_POST['user_id'] ?? 0);
$name     = trim($_POST['name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$category = $_POST['category'] ?? '';
$newPass  = $_POST['new_password'] ?? '';

$errors = [];
if ($id <= 0)                                           $errors[] = 'Invalid user.';
if ($name === '' || strlen($name) > 255)             $errors[] = 'Name is required.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL))         $errors[] = 'Enter a valid email address.';
if (!preg_match('/^[0-9]{10,11}$/', $phone))            $errors[] = 'Phone must be 10 or 11 digits.';
if (!in_array($category, ['Staff', 'Student', 'Public'], true)) $errors[] = 'Invalid category.';
if ($newPass !== '' && (strlen($newPass) < 6 || strlen($newPass) > 32)) $errors[] = 'New password must be 6 to 32 characters.';

if (!$errors) {   // email must be unique (ignore this user's own row)
    $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ? AND user_id <> ?");
    $stmt->bind_param('si', $email, $id);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) $errors[] = 'That email is already used by another user.';
    $stmt->close();
}

if ($errors) {
    foreach ($errors as $err) flash_set('error', $err);
    redirect('edit.php?id=' . $id);
}

if ($newPass !== '') {
    $hash = password_hash($newPass, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, phone = ?, category = ?, password = ? WHERE user_id = ?");
    $stmt->bind_param('sssssi', $name, $email, $phone, $category, $hash, $id);
} else {
    $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, phone = ?, category = ? WHERE user_id = ?");
    $stmt->bind_param('ssssi', $name, $email, $phone, $category, $id);
}
if ($stmt->execute()) {
    if ($id === (int)$_SESSION['user_id']) { $_SESSION['name'] = $name; }
    flash_set('success', 'User updated successfully.');
} else {
    flash_set('error', 'Could not update user.');
}
$stmt->close();
redirect('manage.php');
