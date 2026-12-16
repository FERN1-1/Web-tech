<?php
// MODULE 1 - 1.1 User Registration (form). Author: Member 1
require_once __DIR__ . '/../config.php';
require_once ROOT_PATH . '/include/auth_check.php';
if (is_logged_in()) { redirect(BASE_URL . '/index.php'); }

$old = $_SESSION['old'] ?? [];      // keeps typed values after a validation error
unset($_SESSION['old']);

$pageTitle = 'Register';
$activePage = 'register';
$heroTitle = 'Create Your Account';
$heroSub = 'Join JomJoin to discover and register for community events';
include ROOT_PATH . '/include/head.php';
include ROOT_PATH . '/include/topNav.php';
include ROOT_PATH . '/include/hero.php';
?>
<main>
    <?php flash_show(); ?>
    <div class="form-card">
        <h2>Register</h2>
        <form action="register_action.php" method="post" id="registerForm" name="registerForm">
            <fieldset>
                <legend>Category</legend>
                <?php foreach (['Staff', 'Student', 'Public'] as $i => $c): ?>
                    <label>
                        <input type="radio" name="category" value="<?= $c ?>"
                               <?= ($old['category'] ?? '') === $c ? 'checked' : '' ?> <?= $i === 0 ? 'required' : '' ?>> <?= $c ?>
                    </label>
                <?php endforeach; ?>
            </fieldset>
            <div class="field">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" required autocomplete="name" placeholder="Jane Doe"
                       value="<?= e($old['name'] ?? '') ?>">
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required autocomplete="email" placeholder="you@example.edu"
                       value="<?= e($old['email'] ?? '') ?>">
            </div>
            <div class="field">
                <label for="phone">Phone</label>
                <input type="tel" id="phone" name="phone" required autocomplete="tel" placeholder="0123456789"
                       value="<?= e($old['phone'] ?? '') ?>">
                <div class="hint">10 or 11 digits, numbers only</div>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required minlength="6" maxlength="32"
                       autocomplete="new-password" placeholder="Choose a password">
                <div class="hint">6 to 32 characters</div>
            </div>
            <div class="field">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required minlength="6" maxlength="32"
                       autocomplete="new-password" placeholder="Re-enter password">
            </div>
            <div class="actions">
                <button type="submit" class="btn">Register</button>
                <button type="reset" class="btn btn-secondary">Reset</button>
            </div>
            <p id="output"></p>
        </form>
        <p class="form-links">Already have an account? <a href="login.php">Login here</a></p>
    </div>
</main>
<script>
// Client-side validation (Lab 03). The server validates again in register_action.php.
document.getElementById("registerForm").addEventListener("submit", function (e) {
    const phone = document.getElementById("phone").value.trim();
    const pw = document.getElementById("password").value;
    const pw2 = document.getElementById("confirm_password").value;
    const out = document.getElementById("output");
    let msg = "";
    if (!/^[0-9]{10,11}$/.test(phone)) msg = "Phone number must be 10 or 11 digits (numbers only).";
    else if (pw.length < 6 || pw.length > 32) msg = "Password must be between 6 and 32 characters.";
    else if (pw !== pw2) msg = "Passwords do not match.";
    if (msg) {
        e.preventDefault();
        out.style.color = "red";
        out.textContent = msg;
    }
});
</script>
<?php include ROOT_PATH . '/include/footer.php'; ?>
