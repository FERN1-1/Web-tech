<?php
// MODULE 1 - 1.1 User Registration (handler). Author: Member 1
// Security: prepared statements (SQL injection), password_hash, server-side validation,
// role is NEVER read from the form.
require_once __DIR__ . '/../config.php';
require_once ROOT_PATH . '/include/auth_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('register.php'); }

$category = $_POST['category'] ?? '';
$name     = trim($_POST['name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm_password'] ?? '';

$errors = [];
if (!in_array($category, ['Staff', 'Student', 'Public'], true)) $errors[] = 'Please select a valid category.';
if ($name === '' || strlen($name) > 255)                     $errors[] = 'Full name is required.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL))                 $errors[] = 'Please enter a valid email address.';
if (!preg_match('/^[0-9]{10,11}$/', $phone))                    $errors[] = 'Phone number must be 10 or 11 digits.';
if (strlen($password) < 6 || strlen($password) > 32)            $errors[] = 'Password must be 6 to 32 characters.';
if ($password !== $confirm)                                     $errors[] = 'Passwords do not match.';

if (!$errors) {
    $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) $errors[] = 'This email is already registered.';
    $stmt->close();
}

if (!$errors) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (category, name, email, phone, password, role) VALUES (?, ?, ?, ?, ?, 'Participant')");
    $stmt->bind_param('sssss', $category, $name, $email, $phone, $hash);
    if ($stmt->execute()) {
        $stmt->close();
        flash_set('success', 'Registration successful! You can now log in.');
        redirect('login.php');
    }
    $errors[] = ($stmt->errno === 1062) ? 'This email is already registered.' : 'Registration failed. Please try again.';
    $stmt->close();
}

foreach ($errors as $err) flash_set('error', $err);
$_SESSION['old'] = ['category' => $category, 'name' => $name, 'email' => $email, 'phone' => $phone];
redirect('register.php');
