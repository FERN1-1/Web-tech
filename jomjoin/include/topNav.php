<?php
// Responsive menu (Lab 03). Set $activePage = 'home' | 'login' | 'register' | 'profile'
$activePage = $activePage ?? '';
?>
<nav class="navbar">
    <div class="nav-container">
        <a href="<?= BASE_URL ?>/index.php" class="brand">JomJoin</a>
        <div class="menu-icon" id="menu-icon">
            <i class="fas fa-bars"></i>
        </div>
        <ul class="nav-links" id="nav-links">
            <li><a href="<?= BASE_URL ?>/index.php" class="<?= $activePage === 'home' ? 'active' : '' ?>">Home</a></li>
            <?php if (is_logged_in()): ?>
                <li><a href="<?= BASE_PATH_AUTH ?>profile.php" class="<?= $activePage === 'profile' ? 'active' : '' ?>">Profile (<?= e($_SESSION['name'] ?? '') ?>)</a></li>
                <?php if ($_SESSION['role'] === 'Admin'): ?>
                    <li><a href="<?= BASE_PATH_ADMIN ?>index.php">Admin Panel</a></li>
                <?php endif; ?>
                <li><a href="<?= BASE_PATH_AUTH ?>logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="<?= BASE_PATH_AUTH ?>register.php" class="<?= $activePage === 'register' ? 'active' : '' ?>">Register</a></li>
                <li><a href="<?= BASE_PATH_AUTH ?>login.php" class="<?= $activePage === 'login' ? 'active' : '' ?>">Login</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>
