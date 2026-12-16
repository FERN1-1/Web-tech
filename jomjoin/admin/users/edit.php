<?php
// MODULE 2 - 2.2 Edit User Information (form). Author: Member 1
require_once __DIR__ . '/../../config.php';
require_once ROOT_PATH . '/include/auth_check.php';
require_role(['Admin']);

$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT user_id, name, email, phone, category FROM users WHERE user_id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    flash_set('error', 'User not found.');
    redirect('manage.php');
}

$pageTitle = 'Edit User';
$heroTitle = 'JomJoin - Edit User';
$adminActive = 'users';
include ROOT_PATH_ADMIN . 'include/adminTop.php';
?>
<h2>Edit User</h2>
<div class="form-card">
    <form action="edit_action.php" method="post">
        <input type="hidden" name="user_id" value="<?= (int)$user['user_id'] ?>">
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
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required value="<?= e($user['email']) ?>">
        </div>
        <div class="field">
            <label for="phone">Phone</label>
            <input type="tel" id="phone" name="phone" required pattern="[0-9]{10,11}" value="<?= e($user['phone']) ?>">
            <div class="hint">10 or 11 digits, numbers only</div>
        </div>
        <div class="field">
            <label for="new_password">New Password (optional)</label>
            <input type="password" id="new_password" name="new_password" minlength="6" maxlength="32" autocomplete="new-password">
            <div class="hint">Leave blank to keep the current password</div>
        </div>
        <div class="actions">
            <button type="submit" class="btn">Update User</button>
            <a href="manage.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
<?php include ROOT_PATH_ADMIN . 'include/adminBottom.php'; ?>
