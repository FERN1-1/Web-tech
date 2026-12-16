<?php
// Admin dashboard (basic user statistics). Author: Member 1
// Member 4 (Module 8) can extend this page with event/attendance statistics.
require_once __DIR__ . '/../config.php';
require_once ROOT_PATH . '/include/auth_check.php';
require_role(['Admin']);

$r = $conn->query("SELECT COUNT(*) AS total,
                          SUM(role = 'Admin') AS admins,
                          SUM(role = 'Organizer') AS organizers,
                          SUM(role = 'Participant') AS participants,
                          SUM(status = 'inactive') AS inactive
                   FROM users");
$s = $r->fetch_assoc();
$recent = $conn->query("SELECT name, email, role, created_at FROM users ORDER BY created_at DESC, user_id DESC LIMIT 5");

$pageTitle = 'Admin Dashboard';
$heroTitle = 'JomJoin - Admin Dashboard';
$adminActive = 'dashboard';
include ROOT_PATH_ADMIN . 'include/adminTop.php';
?>
<h2>Welcome, <?= e($_SESSION['name']) ?></h2>
<div class="stat-grid">
    <div class="stat-card"><div class="num"><?= (int)$s['total'] ?></div><div class="lbl">Total Users</div></div>
    <div class="stat-card"><div class="num"><?= (int)$s['admins'] ?></div><div class="lbl">Admins</div></div>
    <div class="stat-card"><div class="num"><?= (int)$s['organizers'] ?></div><div class="lbl">Organizers</div></div>
    <div class="stat-card"><div class="num"><?= (int)$s['participants'] ?></div><div class="lbl">Participants</div></div>
    <div class="stat-card"><div class="num"><?= (int)$s['inactive'] ?></div><div class="lbl">Deactivated</div></div>
</div>

<h2>Latest Registrations</h2>
<table class="data-table">
    <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Registered</th></tr></thead>
    <tbody>
    <?php while ($row = $recent->fetch_assoc()): ?>
        <tr>
            <td data-label="Name"><?= e($row['name']) ?></td>
            <td data-label="Email"><?= e($row['email']) ?></td>
            <td data-label="Role"><span class="badge badge-<?= e($row['role']) ?>"><?= e($row['role']) ?></span></td>
            <td data-label="Registered"><?= e(date('d M Y, H:i', strtotime($row['created_at']))) ?></td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>
<?php include ROOT_PATH_ADMIN . 'include/adminBottom.php'; ?>
