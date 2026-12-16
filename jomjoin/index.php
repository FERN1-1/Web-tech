<?php
// Home page + event listing (shared). Author: Member 1 (layout), event data comes from Module 3/4.
require_once __DIR__ . '/config.php';
require_once ROOT_PATH . '/include/auth_check.php';

$pageTitle = 'Home';
$activePage = 'home';
$heroSmall = false;
$heroTitle = 'JomJoin Event Registration System';
$heroSub = 'Organize, manage, and join community events seamlessly';

// Event listing: works once Member 2 creates the `events` table.
$events = false;
$result = $conn->query("SELECT event_name, poster_path FROM events ORDER BY event_date DESC LIMIT 6");
if ($result && $result->num_rows > 0) { $events = $result; }

include ROOT_PATH . '/include/head.php';
include ROOT_PATH . '/include/topNav.php';
include ROOT_PATH . '/include/hero.php';
?>
<main>
    <?php flash_show(); ?>
    <section class="intro">
        <h2>Welcome to JomJoin</h2>
        <p>This system helps you manage and explore upcoming community events efficiently.
           Register or log in to get started.</p>
        <?php if (!is_logged_in()): ?>
            <a href="<?= BASE_PATH_AUTH ?>register.php" class="btn">Register</a>
            <a href="<?= BASE_PATH_AUTH ?>login.php" class="btn btn-secondary">Login</a>
        <?php else: ?>
            <p style="margin-top:10px;">Hello, <strong><?= e($_SESSION['name']) ?></strong>
               <span class="badge badge-<?= e($_SESSION['role']) ?>"><?= e($_SESSION['role']) ?></span></p>
        <?php endif; ?>
    </section>

    <section class="listing">
        <h3>Event Listing</h3>
        <?php if ($events): ?>
            <div class="event-grid">
                <?php while ($row = $events->fetch_assoc()): ?>
                    <div class="event-card">
                        <?php if (!empty($row['poster_path'])): ?>
                            <img src="<?= BASE_PATH_UPLOADS . e($row['poster_path']) ?>" alt="<?= e($row['event_name']) ?>">
                        <?php endif; ?>
                        <h4><?= e($row['event_name']) ?></h4>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p class="empty-note">No events available yet.</p>
        <?php endif; ?>
    </section>
</main>
<?php include ROOT_PATH . '/include/footer.php'; ?>
