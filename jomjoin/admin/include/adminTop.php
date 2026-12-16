<?php
// Opens the admin layout: head + hero + sidebar + <main>. Set $pageTitle, $heroTitle, $adminActive first.
$useAdminCss = true;
include ROOT_PATH . '/include/head.php';
?>
<header class="hero hero-small admin-hero">
    <div class="overlay"></div>
    <div class="hero-content">
        <h1><?= e($heroTitle ?? 'Admin Panel') ?></h1>
    </div>
</header>
<div class="admin-container">
    <?php include ROOT_PATH_ADMIN . 'include/sidebar.php'; ?>
    <main class="main-content" id="main-content">
        <?php flash_show(); ?>
