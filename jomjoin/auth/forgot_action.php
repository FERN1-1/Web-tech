<?php
// MODULE 1 - 1.3 Forgot Password (creates a reset token). Author: Member 1
// Only the SHA-256 hash of the token is stored; the token itself goes in the link.
// XAMPP cannot send email, so in demo mode the link is shown on screen (see config.php).
require_once __DIR__ . '/../config.php';
require_once ROOT_PATH . '/include/auth_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('forgot_password.php'); }

$email = trim($_POST['email'] ?? '');
$resetLink = null;

if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $token = bin2hex(random_bytes(16));
    $tokenHash = hash('sha256', $token);
    $stmt = $conn->prepare("UPDATE users SET reset_token = ?, reset_expires = DATE_ADD(NOW(), INTERVAL 15 MINUTE)
                            WHERE email = ? AND status = 'active'");
    $stmt->bind_param('ss', $tokenHash, $email);
    $stmt->execute();
    if ($stmt->affected_rows > 0) {
        $resetLink = BASE_PATH_AUTH . 'reset_password.php?token=' . $token;
    }
    $stmt->close();
}

$pageTitle = 'Forgot Password';
$heroTitle = 'Forgot Password';
$heroSub = '';
include ROOT_PATH . '/include/head.php';
include ROOT_PATH . '/include/topNav.php';
include ROOT_PATH . '/include/hero.php';
?>
<main>
    <div class="form-card">
        <h2>Check Your Email</h2>
        <div class="alert alert-info">If that email is registered, a password reset link has been sent. The link is valid for 15 minutes.</div>
        <?php if (DEMO_SHOW_RESET_LINK && $resetLink): ?>
            <div class="alert alert-success">
                <strong>Demo mode (no mail server):</strong><br>
                <a href="<?= e($resetLink) ?>">Click here to reset your password</a>
            </div>
        <?php endif; ?>
        <p class="form-links"><a href="login.php">Back to Login</a></p>
    </div>
</main>
<?php include ROOT_PATH . '/include/footer.php'; ?>
