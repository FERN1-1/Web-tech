<?php
// MODULE 1 - 1.3 Forgot Password (new password form). Author: Member 1
require_once __DIR__ . '/../config.php';
require_once ROOT_PATH . '/include/auth_check.php';

$token = $_GET['token'] ?? '';
$validToken = false;
if (preg_match('/^[a-f0-9]{32}$/', $token)) {
    $tokenHash = hash('sha256', $token);
    $stmt = $conn->prepare("SELECT user_id FROM users WHERE reset_token = ? AND reset_expires > NOW() AND status = 'active'");
    $stmt->bind_param('s', $tokenHash);
    $stmt->execute();
    $stmt->store_result();
    $validToken = $stmt->num_rows === 1;
    $stmt->close();
}

$pageTitle = 'Reset Password';
$heroTitle = 'Reset Password';
$heroSub = 'Choose a new password';
include ROOT_PATH . '/include/head.php';
include ROOT_PATH . '/include/topNav.php';
include ROOT_PATH . '/include/hero.php';
?>
<main>
    <?php flash_show(); ?>
    <div class="form-card">
        <?php if ($validToken): ?>
            <h2>New Password</h2>
            <form action="reset_action.php" method="post">
                <input type="hidden" name="token" value="<?= e($token) ?>">
                <div class="field">
                    <label for="password">New Password</label>
                    <input type="password" id="password" name="password" required minlength="6" maxlength="32" autocomplete="new-password">
                    <div class="hint">6 to 32 characters</div>
                </div>
                <div class="field">
                    <label for="confirm_password">Confirm New Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required minlength="6" maxlength="32" autocomplete="new-password">
                </div>
                <button type="submit" class="btn">Update Password</button>
            </form>
        <?php else: ?>
            <h2>Link Not Valid</h2>
            <div class="alert alert-error">This reset link is invalid or has expired.</div>
            <p class="form-links"><a href="forgot_password.php">Request a new link</a></p>
        <?php endif; ?>
    </div>
</main>
<?php include ROOT_PATH . '/include/footer.php'; ?>
