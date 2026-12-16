<?php
// MODULE 1 - 1.2 Login (form). Author: Member 1
require_once __DIR__ . '/../config.php';
require_once ROOT_PATH . '/include/auth_check.php';
if (is_logged_in()) { redirect(BASE_URL . '/index.php'); }
if (isset($_GET['logout'])) { flash_set('success', 'You have been logged out.'); }

$pageTitle = 'Login';
$activePage = 'login';
$heroTitle = 'Welcome Back';
$heroSub = 'Login to manage and join events';
include ROOT_PATH . '/include/head.php';
include ROOT_PATH . '/include/topNav.php';
include ROOT_PATH . '/include/hero.php';
?>
<main>
    <?php flash_show(); ?>
    <div class="form-card">
        <h2>Login to Your Account</h2>
        <form action="login_action.php" method="post">
            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required autocomplete="email">
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required autocomplete="current-password">
            </div>
            <button type="submit" class="btn">Login</button>
        </form>
        <p class="form-links">
            <a href="register.php">Don't have an account? Register here</a><br>
            <a href="forgot_password.php">Forgot your password?</a>
        </p>
    </div>
</main>
<?php include ROOT_PATH . '/include/footer.php'; ?>
