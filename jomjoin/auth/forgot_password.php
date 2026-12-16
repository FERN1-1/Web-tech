<?php
// MODULE 1 - 1.3 Forgot Password (request form). Author: Member 1
require_once __DIR__ . '/../config.php';
require_once ROOT_PATH . '/include/auth_check.php';

$pageTitle = 'Forgot Password';
$heroTitle = 'Forgot Password';
$heroSub = 'Enter your email to get a password reset link';
include ROOT_PATH . '/include/head.php';
include ROOT_PATH . '/include/topNav.php';
include ROOT_PATH . '/include/hero.php';
?>
<main>
    <?php flash_show(); ?>
    <div class="form-card">
        <h2>Reset Your Password</h2>
        <form action="forgot_action.php" method="post">
            <div class="field">
                <label for="email">Registered Email</label>
                <input type="email" id="email" name="email" required autocomplete="email">
            </div>
            <button type="submit" class="btn">Send Reset Link</button>
        </form>
        <p class="form-links"><a href="login.php">Back to Login</a></p>
    </div>
</main>
<?php include ROOT_PATH . '/include/footer.php'; ?>
