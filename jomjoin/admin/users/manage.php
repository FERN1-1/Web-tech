<?php
// MODULE 2 - 2.1 View User List (+ search, role filter, pagination). Author: Member 1
// Also contains the buttons for 2.3 (deactivate/delete) and 2.4 (assign role).
require_once __DIR__ . '/../../config.php';
require_once ROOT_PATH . '/include/auth_check.php';
require_role(['Admin']);

$validRoles = ['Admin', 'Organizer', 'Participant'];
$q          = trim($_GET['q'] ?? '');
$roleFilter = $_GET['role'] ?? '';

// Build the WHERE clause with prepared-statement parameters
$where = []; $types = ''; $params = [];
if ($q !== '') {
    $where[] = "(name LIKE ? OR email LIKE ?)";
    $like = '%' . $q . '%';
    $types .= 'ss'; $params[] = $like; $params[] = $like;
}
if (in_array($roleFilter, $validRoles, true)) {
    $where[] = "role = ?";
    $types .= 's'; $params[] = $roleFilter;
}
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// Pagination
$perPage = 10;
$stmt = $conn->prepare("SELECT COUNT(*) FROM users $whereSql");
if ($types !== '') { $stmt->bind_param($types, ...$params); }
$stmt->execute();
$stmt->bind_result($total);
$stmt->fetch();
$stmt->close();

$pages  = max(1, (int)ceil($total / $perPage));
$page   = min($pages, max(1, (int)($_GET['page'] ?? 1)));
$offset = ($page - 1) * $perPage;

$stmt = $conn->prepare("SELECT user_id, name, email, phone, category, role, status, created_at
                        FROM users $whereSql ORDER BY created_at DESC, user_id DESC LIMIT ? OFFSET ?");
$allTypes = $types . 'ii';
$allParams = array_merge($params, [$perPage, $offset]);
$stmt->bind_param($allTypes, ...$allParams);
$stmt->execute();
$result = $stmt->get_result();

$pageTitle = 'Manage Users';
$heroTitle = 'JomJoin - Manage Users';
$adminActive = 'users';
include ROOT_PATH_ADMIN . 'include/adminTop.php';
?>
<h2>Manage Users (<?= (int)$total ?>)</h2>

<form method="get" class="toolbar">
    <input type="text" name="q" placeholder="Search name or email" value="<?= e($q) ?>">
    <select name="role">
        <option value="">All roles</option>
        <?php foreach ($validRoles as $r): ?>
            <option value="<?= $r ?>" <?= $roleFilter === $r ? 'selected' : '' ?>><?= $r ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-sm">Search</button>
    <a href="manage.php" class="btn btn-secondary btn-sm">Clear</a>
</form>

<?php if ($result->num_rows > 0): ?>
<table class="data-table">
    <thead>
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Category</th><th>Role</th><th>Status</th><th>Actions</th></tr>
    </thead>
    <tbody>
    <?php while ($row = $result->fetch_assoc()): $isSelf = ((int)$row['user_id'] === (int)$_SESSION['user_id']); ?>
        <tr>
            <td data-label="ID"><?= (int)$row['user_id'] ?></td>
            <td data-label="Name"><?= e($row['name']) ?><?= $isSelf ? ' <em>(you)</em>' : '' ?></td>
            <td data-label="Email"><?= e($row['email']) ?></td>
            <td data-label="Phone"><?= e($row['phone']) ?></td>
            <td data-label="Category"><?= e($row['category']) ?></td>
            <td data-label="Role">
                <?php if ($isSelf): ?>
                    <span class="badge badge-<?= e($row['role']) ?>"><?= e($row['role']) ?></span>
                <?php else: ?>
                    <form action="role_action.php" method="post" class="inline-form">
                        <input type="hidden" name="user_id" value="<?= (int)$row['user_id'] ?>">
                        <select name="role">
                            <?php foreach ($validRoles as $r): ?>
                                <option value="<?= $r ?>" <?= $row['role'] === $r ? 'selected' : '' ?>><?= $r ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-sm">Save</button>
                    </form>
                <?php endif; ?>
            </td>
            <td data-label="Status"><span class="badge badge-<?= e($row['status']) ?>"><?= e(ucfirst($row['status'])) ?></span></td>
            <td data-label="Actions">
                <a href="edit.php?id=<?= (int)$row['user_id'] ?>" class="btn btn-sm">Edit</a>
                <?php if (!$isSelf): ?>
                    <form action="status_action.php" method="post" class="inline-form"
                          onsubmit="return confirm('<?= $row['status'] === 'active' ? 'Deactivate' : 'Activate' ?> this user?')">
                        <input type="hidden" name="user_id" value="<?= (int)$row['user_id'] ?>">
                        <button type="submit" class="btn btn-sm btn-warning"><?= $row['status'] === 'active' ? 'Deactivate' : 'Activate' ?></button>
                    </form>
                    <form action="delete_action.php" method="post" class="inline-form"
                          onsubmit="return confirm('Permanently delete this user? This cannot be undone.')">
                        <input type="hidden" name="user_id" value="<?= (int)$row['user_id'] ?>">
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

<?php if ($pages > 1): ?>
<div class="pagination">
    <?php for ($i = 1; $i <= $pages; $i++):
        $link = 'manage.php?' . http_build_query(['q' => $q, 'role' => $roleFilter, 'page' => $i]); ?>
        <?php if ($i === $page): ?><span class="current"><?= $i ?></span>
        <?php else: ?><a href="<?= e($link) ?>"><?= $i ?></a><?php endif; ?>
    <?php endfor; ?>
</div>
<?php endif; ?>
<p class="note">Tip: deactivate a user instead of deleting if they already have registrations or feedback.</p>
<?php else: ?>
    <p class="empty-note" style="text-align:center;">No users found.</p>
<?php endif; ?>
<?php
$stmt->close();
include ROOT_PATH_ADMIN . 'include/adminBottom.php';
