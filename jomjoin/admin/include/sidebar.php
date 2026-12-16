<?php
// Admin sidebar. Set $adminActive = 'dashboard' | 'users' before including.
// Other members: add your menu items in the marked place below.
$adminActive = $adminActive ?? '';
?>
<aside class="sidebar">
    <a href="<?= BASE_PATH_ADMIN ?>index.php" class="<?= $adminActive === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
    <button type="button" class="submenu-toggle">Users &#9662;</button>
    <ul class="submenu <?= $adminActive === 'users' ? 'show' : '' ?>">
        <li><a href="<?= BASE_PATH_ADMIN_USERS ?>manage.php" class="<?= $adminActive === 'users' ? 'active' : '' ?>">Manage Users</a></li>
    </ul>
    <!-- ===== Other members: add your admin menu items here ===== -->
    <a href="<?= BASE_URL ?>/index.php">View Website</a>
    <a href="<?= BASE_PATH_AUTH ?>logout.php">Logout</a>
</aside>
