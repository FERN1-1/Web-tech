<?php
// Hero banner (Lab 02). Set $heroTitle, $heroSub and $heroSmall (false = big home banner)
$heroSmall = $heroSmall ?? true;
?>
<header class="hero <?= $heroSmall ? 'hero-small' : '' ?>">
    <div class="overlay"></div>
    <div class="hero-content">
        <?php if (!$heroSmall): ?>
            <img src="<?= BASE_PATH_IMG ?>logo.jpg" alt="JomJoin Logo" class="logo" onerror="this.style.display='none'">
        <?php endif; ?>
        <h1><?= e($heroTitle ?? 'JomJoin') ?></h1>
        <?php if (!empty($heroSub)): ?><p><?= e($heroSub) ?></p><?php endif; ?>
    </div>
</header>
