<?php
// MODULE 1 - 1.4 Profile Management (form). Author: Member 1
// The user is taken from the SESSION, never from the URL.
require_once __DIR__ . '/../config.php';
require_once ROOT_PATH . '/include/auth_check.php';
require_login();

$stmt = $conn->prepare("SELECT name, email, phone, category, role, created_at FROM users WHERE user_id = ?");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

$pageTitle = 'My Profile';
$activePage = 'profile';
$heroTitle = 'My Profile';
$heroSub = 'View and update your account details';
include ROOT_PATH . '/include/head.php';
include ROOT_PATH . '/include/topNav.php';
include ROOT_PATH . '/include/hero.php';
?>
<main>
    <?php flash_show(); ?>
    <div class="form-card">
        <h2>Account Details</h2>
        <ul class="info-list">
            <li><strong>Role:</strong> <span class="badge badge-<?= e($user['role']) ?>"><?= e($user['role']) ?></span></li>
            <li><strong>Member since:</strong> <?= e(date('d M Y', strtotime($user['created_at']))) ?></li>
        </ul>
        <form action="profile_action.php" method="post">
            <input type="hidden" name="action" value="update_profile">
            <fieldset>
                <legend>Category</legend>
                <?php foreach (['Staff', 'Student', 'Public'] as $c): ?>
                    <label><input type="radio" name="category" value="<?= $c ?>" <?= $user['category'] === $c ? 'checked' : '' ?> required> <?= $c ?></label>
                <?php endforeach; ?>
            </fieldset>
            <div class="field">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" required value="<?= e($user['name']) ?>">
            </div>
            <div class="field">
                <label for="email">Email (cannot be changed)</label>
                <input type="email" id="email" value="<?= e($user['email']) ?>" readonly>
            </div>
            <div class="field">
                <label for="phone">Phone</label>
                <input type="tel" id="phone" name="phone" required pattern="[0-9]{10,11}" value="<?= e($user['phone']) ?>">
                <div class="hint">10 or 11 digits, numbers only</div>
            </div>
            <button type="submit" class="btn">Save Changes</button>
        </form>
    </div>

    <div class="form-card section-gap">
        <h2>Change Password</h2>
        <form action="profile_action.php" method="post">
            <input type="hidden" name="action" value="change_password">
            <div class="field">
                <label for="current_password">Current Password</label>
                <input type="password" id="current_password" name="current_password" required autocomplete="current-password">
            </div>
            <div class="field">
                <label for="new_password">New Password</label>
                <input type="password" id="new_password" name="new_password" required minlength="6" maxlength="32" autocomplete="new-password">
                <div class="hint">6 to 32 characters</div>
            </div>
            <div class="field">
                <label for="confirm_password">Confirm New Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required minlength="6" maxlength="32" autocomplete="new-password">
            </div>
            <button type="submit" class="btn">Update Password</button>
        </form>
    </div>
</main>
<?php include ROOT_PATH . '/include/footer.php'; ?>
